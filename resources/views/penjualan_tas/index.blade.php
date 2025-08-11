@extends('layouts.app')

@section('content')
<h3>Data Penjualan Tas</h3>
<a href="{{ route('penjualanTas.create') }}">Tambah Data</a>

{{-- ===== FORM FILTER ===== --}}
<form method="GET" action="{{ route('penjualanTas.index') }}">
    <label>Jenis Tas: </label>
    <select name="jenis_tas">
        <option value="">Semua</option>
        <option value="ransel" {{ request('jenis_tas')=='ransel'?'selected':'' }}>Ransel</option>
        <option value="selempang" {{ request('jenis_tas')=='selempang'?'selected':'' }}>Selempang</option>
        <option value="travel" {{ request('jenis_tas')=='travel'?'selected':'' }}>Travel</option>
    </select>

    <label>Nama Pembeli: </label>
    <input type="text" name="nama_pembeli" value="{{ request('nama_pembeli') }}">

    <label>Tanggal Awal: </label>
    <input type="date" name="start_date" value="{{ request('start_date') }}">

    <label>Tanggal Akhir: </label>
    <input type="date" name="end_date" value="{{ request('end_date') }}">

    <button type="submit">Filter</button>
</form>
<br>
{{-- ===== END FILTER ===== --}}

<table border="1">
   ...
</table>

<div class="mt-3">
    {{ $data->appends(request()->input())->links() }}
</div>
@endsection
