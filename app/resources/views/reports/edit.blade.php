@extends('layout')
@section('title','Edit Laporan #'.$report->id)
@section('content')
<div class="card" style="max-width:760px;margin:auto"><h1>Edit Laporan #{{ $report->id }}</h1>
<form method="POST" action="{{ route('reports.update',$report) }}">@csrf @method('PUT')
<label>Judul<input name="title" value="{{ old('title',$report->title) }}" required></label>
<label>Deskripsi<textarea name="description" rows="4" required>{{ old('description',$report->description) }}</textarea></label>
<div class="form-grid">
<label>Jenis masalah<select name="issue_type">@foreach(['Bulky Items','Active Camp','Abandoned Camp','Litter','Illegal Dumping','Other'] as $issue)<option @selected(old('issue_type',$report->issue_type) === $issue)>{{ $issue }}</option>@endforeach</select></label>
<label>Prioritas<select name="priority">@foreach(['Low','Medium','High','Critical'] as $priority)<option @selected(old('priority',$report->priority) === $priority)>{{ $priority }}</option>@endforeach</select></label>
</div>
<label>Alamat<textarea name="address" rows="2" required>{{ old('address',$report->address) }}</textarea></label>
<div class="form-grid">
<label>Kode pos<input name="zipcode" value="{{ old('zipcode',$report->zipcode) }}"></label>
<label>Lintang<input name="latitude" type="number" step="0.0000001" value="{{ old('latitude',$report->latitude) }}"></label>
<label>Bujur<input name="longitude" type="number" step="0.0000001" value="{{ old('longitude',$report->longitude) }}"></label>
</div>
<button class="btn" style="margin-top:16px">Simpan Perubahan</button>
</form></div>
@if(auth()->user()->role === 'officer')
<div class="card" style="max-width:760px;margin:18px auto">
<h2>Perbarui Status Petugas</h2>
<form method="POST" action="{{ route('reports.status',$report) }}">
@csrf @method('PATCH')
<label>Status
<select name="status" required>
@foreach(['New','In Process','Referred','Closed'] as $status)<option @selected($report->status === $status)>{{ $status }}</option>@endforeach
</select>
</label>
<label>Catatan tindak lanjut (wajib)<input name="note" value="{{ old('note') }}" minlength="5" maxlength="1000" required placeholder="Contoh: Tim lapangan telah ditugaskan"></label>
<button class="btn" style="margin-top:16px">Perbarui Status</button>
</form>
</div>
@endif
@endsection
