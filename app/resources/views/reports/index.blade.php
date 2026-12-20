@extends('layout')
@section('title','Daftar Laporan - EcoReport')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center"><h1>Daftar Laporan</h1><a class="btn" href="{{ route('reports.create') }}">+ Buat Laporan</a></div>
<div class="card">
    <form method="GET" class="form-grid">
        <label>Cari<input name="q" value="{{ request('q') }}" placeholder="Judul, alamat, atau jenis"></label>
        <label>Status
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach(['New','In Process','Referred','Closed'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </label>
    </form>
</div>
<div class="card">
<table><thead><tr><th>ID</th><th>Laporan</th><th>Lokasi</th><th>Status</th><th>Prioritas</th></tr></thead><tbody>
@forelse($reports as $report)
<tr><td>#{{ $report->id }}</td><td><a href="{{ route('reports.show',$report) }}"><strong>{{ $report->title }}</strong></a><br><span class="muted">{{ $report->issue_type }}</span></td><td>{{ $report->address }}</td><td><span class="badge {{ strtolower(str_replace(' ','-', $report->status)) }}">{{ $report->status }}</span></td><td>{{ $report->priority }}</td></tr>
@empty
<tr><td colspan="5">Tidak ada laporan.</td></tr>
@endforelse
</tbody></table>
<div style="margin-top:16px">{{ $reports->links() }}</div>
</div>
@endsection
