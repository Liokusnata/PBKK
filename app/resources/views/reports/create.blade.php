@extends('layout')
@section('title','Buat Laporan - EcoReport')
@section('content')
<div class="card" style="max-width:760px;margin:auto"><h1>Buat Laporan Sampah</h1>
<form method="POST" action="{{ route('reports.store') }}">@csrf
<label>Judul<input name="title" value="{{ old('title') }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</label>
<label>Deskripsi<textarea name="description" rows="4" required>{{ old('description') }}</textarea>@error('description')<div class="error">{{ $message }}</div>@enderror</label>
<div class="form-grid">
<label>Jenis masalah
<select name="issue_type" required>
@foreach(['Bulky Items','Active Camp','Abandoned Camp','Litter','Illegal Dumping','Other'] as $issue)<option @selected(old('issue_type') === $issue)>{{ $issue }}</option>@endforeach
</select></label>
<label>Prioritas<select name="priority"><option>Low</option><option selected>Medium</option><option>High</option><option>Critical</option></select></label>
</div>
<label>Alamat<textarea name="address" rows="2" required>{{ old('address') }}</textarea>@error('address')<div class="error">{{ $message }}</div>@enderror</label>
<div class="form-grid">
<label>Kode pos<input name="zipcode" value="{{ old('zipcode') }}"></label>
<label>Lintang (latitude)<input name="latitude" value="{{ old('latitude') }}" type="number" step="0.0000001" placeholder="-6.2000000"></label>
<label>Bujur (longitude)<input name="longitude" value="{{ old('longitude') }}" type="number" step="0.0000001" placeholder="106.8166666"></label>
</div>
<button class="btn" style="margin-top:16px">Kirim Laporan</button>
</form></div>
@endsection
