@extends('layouts.app')

@section('content')
<h3>Edit Penjualan Tas</h3>

<form action="{{ route('penjualanTas.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="{{ $item->tanggal }}" required><br>

    <label>Nama Pembeli</label>
    <input type="text" name="nama_pembeli" value="{{ $item->nama_pembeli }}" required><br>

    <label>Jenis Tas</label>
    <input type="text" name="jenis_tas" value="{{ $item->jenis_tas }}" required><br>

    <label>Jumlah</label>
    <input type="number" name="jumlah" value="{{ $item->jumlah }}" required><br>

    <label>Harga Satuan</label>
    <input type="number" name="harga_satuan" value="{{ $item->harga_satuan }}" required><br>

    <button type="submit">Update</button>
</form>
@endsection
