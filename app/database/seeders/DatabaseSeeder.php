<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Report;
use App\Models\ReportUpdate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $officer = User::updateOrCreate(
            ['email' => 'officer@demo.local'],
            ['name' => 'Petugas Lingkungan', 'password' => 'password', 'role' => 'officer']
        );
        User::updateOrCreate(
            ['email' => 'citizen@demo.local'],
            ['name' => 'Warga Demo', 'password' => 'password', 'role' => 'citizen']
        );

        $csvPath = base_path('../get_it_done_illegal_dumping_requests_datasd.csv');
        if (! is_file($csvPath)) {
            $this->command?->warn('Dataset CSV tidak ditemukan di folder PBKK.');
            $issues = ['Bulky Items', 'Litter', 'Illegal Dumping', 'Active Camp', 'Other'];
            $statuses = ['New', 'In Process', 'Referred', 'Closed'];
            for ($index = 1; $index <= 20; $index++) {
                $issue = $issues[($index - 1) % count($issues)];
                $status = $statuses[($index - 1) % count($statuses)];
                $report = Report::updateOrCreate(
                    ['external_id' => 'SYN-' . str_pad((string) $index, 6, '0', STR_PAD_LEFT)],
                    [
                        'title' => 'Laporan sintetis ' . $issue,
                        'description' => 'Data contoh untuk pelaporan ' . $issue . '. Lokasi dan identitas telah dianonimkan.',
                        'address' => 'Lokasi sintetis ' . $index . ', Kecamatan Contoh',
                        'zipcode' => '00000',
                        'latitude' => -6.9000000 + (($index % 20) * 0.001),
                        'longitude' => 107.6000000 + ((intdiv($index, 20) % 20) * 0.001),
                        'issue_type' => $issue,
                        'status' => $status,
                        'priority' => in_array($issue, ['Bulky Items', 'Active Camp'], true) ? 'High' : 'Medium',
                        'origin' => 'Dataset sintetis',
                        'case_age_days' => $index % 15,
                        'date_requested' => now()->subDays($index % 15),
                        'date_closed' => $status === 'Closed' ? now()->subDay() : null,
                        'user_id' => null,
                    ]
                );
                ReportUpdate::firstOrCreate(
                    ['report_id' => $report->id, 'status' => $status],
                    ['user_id' => $officer->id, 'note' => 'Data sintetis awal dibuat untuk demonstrasi lokal.']
                );
            }
            return;
        }

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle);
        $imported = 0;
        while (($row = fgetcsv($handle)) !== false && $imported < 500) {
            $data = array_combine($header, $row);
            if (! $data || empty($data['service_request_id'])) {
                continue;
            }
            $issue = trim((string) ($data['specify_the_issue'] ?: $data['service_name_detail'] ?: 'Other'));
            $description = 'Data contoh untuk pelaporan ' . $issue . '. Lokasi dan identitas telah dianonimkan.';
            $status = trim((string) ($data['status'] ?: 'New'));
            $requested = trim((string) ($data['date_requested'] ?? '')) ?: null;
            $closed = trim((string) ($data['date_closed'] ?? '')) ?: null;
            $priority = in_array($issue, ['Bulky Items', 'Active Camp', 'Abandoned Camp'], true) ? 'High' : 'Medium';

            $externalId = 'SYN-' . str_pad((string) ($imported + 1), 6, '0', STR_PAD_LEFT);
            $syntheticAddress = 'Lokasi sintetis ' . ((($imported % 30) + 1)) . ', Kecamatan Contoh';
            $syntheticLatitude = -6.9000000 + (($imported % 20) * 0.001);
            $syntheticLongitude = 107.6000000 + ((intdiv($imported, 20) % 20) * 0.001);

            $report = Report::updateOrCreate(
                ['external_id' => $externalId],
                [
                    'title' => 'Laporan ' . $issue,
                    'description' => $description,
                    'address' => $syntheticAddress,
                    'zipcode' => '00000',
                    'latitude' => $syntheticLatitude,
                    'longitude' => $syntheticLongitude,
                    'issue_type' => $issue,
                    'status' => $status,
                    'priority' => $priority,
                    'origin' => trim((string) ($data['case_origin'] ?: 'Dataset')),
                    'case_age_days' => is_numeric($data['case_age_days']) ? (int) $data['case_age_days'] : 0,
                    'date_requested' => $requested,
                    'date_closed' => $closed,
                    'user_id' => null,
                ]
            );
            ReportUpdate::firstOrCreate(
                ['report_id' => $report->id, 'status' => $status],
                ['user_id' => $officer->id, 'note' => 'Data awal diimpor dari dataset sintetis/anonim.']
            );
            $imported++;
        }
        fclose($handle);
        $this->command?->info("Berhasil mengimpor {$imported} laporan dataset.");
    }
}
