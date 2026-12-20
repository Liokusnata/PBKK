<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_must_login_before_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_citizen_can_register(): void
    {
        $this->post('/register', [
            'name' => 'Warga Uji',
            'email' => 'uji@example.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'uji@example.local', 'role' => 'citizen']);
    }

    public function test_citizen_can_create_report(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $this->actingAs($citizen)->post('/reports', [
            'title' => 'Kasus sampah di jalan',
            'description' => 'Sampah menumpuk di tepi jalan.',
            'address' => 'Jl. Uji No. 1',
            'zipcode' => '38121',
            'latitude' => -3.8000000,
            'longitude' => 102.2500000,
            'issue_type' => 'Bulky Items',
            'priority' => 'High',
        ])->assertRedirect();
        $this->assertDatabaseHas('reports', ['address' => 'Jl. Uji No. 1', 'status' => 'New']);
    }

    public function test_invalid_report_is_rejected(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $this->actingAs($citizen)->from('/reports/create')->post('/reports', [
            'title' => 'x',
            'description' => 'pendek',
            'address' => 'x',
            'issue_type' => '',
            'priority' => 'Impossible',
        ])->assertSessionHasErrors(['title', 'description', 'address', 'issue_type', 'priority']);
    }

    public function test_officer_can_change_status(): void
    {
        $officer = User::factory()->create(['role' => 'officer']);
        $report = Report::create([
            'title' => 'Laporan uji', 'description' => 'Deskripsi laporan uji.',
            'address' => 'Jl. Uji', 'issue_type' => 'Other', 'status' => 'New',
        ]);
        $this->actingAs($officer)->patch('/reports/' . $report->id . '/status', [
            'status' => 'In Process',
            'note' => 'Petugas ditugaskan.',
        ])->assertRedirect();
        $this->assertDatabaseHas('reports', ['id' => $report->id, 'status' => 'In Process']);
    }

    public function test_citizen_cannot_edit_another_users_report(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $other = User::factory()->create(['role' => 'citizen']);
        $report = Report::create([
            'user_id' => $other->id, 'title' => 'Laporan milik lain',
            'description' => 'Deskripsi cukup panjang.', 'address' => 'Alamat lain',
            'issue_type' => 'Other', 'status' => 'New',
        ]);
        $this->actingAs($citizen)->get('/reports/' . $report->id)->assertForbidden();
    }

    public function test_duplicate_report_is_linked_nearby(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        Report::create([
            'title' => 'Laporan awal', 'description' => 'Deskripsi laporan awal.',
            'address' => 'Jl. Sama', 'latitude' => -3.8000000, 'longitude' => 102.2500000,
            'issue_type' => 'Bulky Items', 'status' => 'New',
        ]);
        $this->actingAs($citizen)->post('/reports', [
            'title' => 'Laporan duplikat', 'description' => 'Deskripsi laporan duplikat.',
            'address' => 'Jl. Sama', 'latitude' => -3.8005000, 'longitude' => 102.2505000,
            'issue_type' => 'Bulky Items', 'priority' => 'High',
        ])->assertRedirect();
        $this->assertDatabaseHas('reports', ['title' => 'Laporan duplikat', 'related_report_id' => 1]);
    }

    public function test_citizen_can_delete_own_new_report(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $report = Report::create([
            'user_id' => $citizen->id, 'title' => 'Laporan hapus',
            'description' => 'Deskripsi laporan hapus.', 'address' => 'Alamat hapus',
            'issue_type' => 'Other', 'status' => 'New',
        ]);
        $this->actingAs($citizen)->delete('/reports/' . $report->id)->assertRedirect('/reports');
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_citizen_cannot_use_officer_status_route(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $report = Report::create([
            'title' => 'Laporan uji akses', 'description' => 'Deskripsi laporan uji akses.',
            'address' => 'Alamat sintetis', 'issue_type' => 'Other', 'status' => 'New',
        ]);

        $this->actingAs($citizen)->patch('/reports/' . $report->id . '/status', [
            'status' => 'Closed',
            'note' => 'Percobaan tidak sah oleh warga.',
        ])->assertForbidden();
        $this->assertDatabaseHas('reports', ['id' => $report->id, 'status' => 'New']);
    }

    public function test_officer_status_route_closes_report(): void
    {
        $officer = User::factory()->create(['role' => 'officer']);
        $report = Report::create([
            'title' => 'Laporan uji tutup', 'description' => 'Deskripsi laporan uji tutup.',
            'address' => 'Alamat sintetis', 'issue_type' => 'Other', 'status' => 'In Process',
        ]);

        $this->actingAs($officer)->patch('/reports/' . $report->id . '/status', [
            'status' => 'Closed',
            'note' => 'Petugas telah menyelesaikan penanganan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reports', ['id' => $report->id, 'status' => 'Closed']);
        $this->assertDatabaseHas('report_updates', ['report_id' => $report->id, 'status' => 'Closed']);
    }

    public function test_coordinate_out_of_range_is_rejected(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $this->actingAs($citizen)->from('/reports/create')->post('/reports', [
            'title' => 'Laporan koordinat', 'description' => 'Deskripsi laporan koordinat.',
            'address' => 'Alamat sintetis', 'latitude' => 91,
            'longitude' => 181, 'issue_type' => 'Other', 'priority' => 'Low',
        ])->assertSessionHasErrors(['latitude', 'longitude']);
    }
}
