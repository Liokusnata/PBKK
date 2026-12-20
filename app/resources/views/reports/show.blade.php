@extends('layout')
@section('title','Laporan #'.$report->id.' - EcoReport')
@section('content')
<div class="card">
<div style="display:flex;justify-content:space-between;gap:12px">
<div><span class="muted">Laporan #{{ $report->id }}</span><h1>{{ $report->title }}</h1></div>
<div class="actions"><a class="btn secondary" href="{{ route('reports.edit',$report) }}">Edit</a>
@if(auth()->user()->role === 'officer' || (auth()->id() === $report->user_id && $report->status === 'New'))
<form method="POST" action="{{ route('reports.destroy',$report) }}" onsubmit="return confirm('Hapus laporan ini?')">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form>@endif
</div></div>
<p>{{ $report->description }}</p>
<div class="grid">
<div><span class="muted">Alamat</span><br><strong>{{ $report->address }}</strong></div>
<div><span class="muted">Status</span><br><strong>{{ $report->status }}</strong></div>
<div><span class="muted">Prioritas</span><br><strong>{{ $report->priority }}</strong></div>
<div><span class="muted">Jenis</span><br><strong>{{ $report->issue_type }}</strong></div>
</div>
@if($report->relatedReport)<p class="alert">Inovasi deteksi duplikasi: laporan ini berdekatan dengan <a href="{{ route('reports.show',$report->relatedReport) }}">laporan #{{ $report->relatedReport->id }}</a>.</p>@endif
</div>
<div class="card"><h2>Riwayat tindak lanjut</h2>
@forelse($report->updates as $update)<p><strong>{{ $update->status }}</strong> - {{ $update->note }}<br><span class="muted">{{ $update->created_at->format('d-m-Y H:i') }} · {{ $update->user?->name ?? 'Sistem' }}</span></p>@empty<p class="muted">Belum ada tindak lanjut.</p>@endforelse
</div>
@endsection
