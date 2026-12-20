@extends('layout')
@section('title','Dashboard - EcoReport')
@section('content')
<h1>Ringkasan Pelaporan Sampah</h1>
<div class="grid">
    <div class="stat"><strong>{{ $stats['total'] }}</strong>Total laporan</div>
    <div class="stat"><strong>{{ $stats['new'] }}</strong>Baru</div>
    <div class="stat"><strong>{{ $stats['in_process'] }}</strong>Sedang diproses</div>
    <div class="stat"><strong>{{ $stats['closed'] }}</strong>Selesai</div>
</div>
<div class="form-grid" style="margin-top:18px">
    <div class="card"><h2>Laporan terbaru</h2>
        @foreach($latest as $report)
            <p><a href="{{ route('reports.show',$report) }}"><strong>#{{ $report->id }}</strong> {{ $report->title }}</a><br><span class="muted">{{ $report->address }}</span></p>
        @endforeach
    </div>
    <div class="card"><h2>Jenis masalah terbanyak</h2>
        @foreach($byIssue as $item)
            <p>{{ $item->issue_type }} <strong style="float:right">{{ $item->total }}</strong></p>
        @endforeach
    </div>
</div>
@endsection
