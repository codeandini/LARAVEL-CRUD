@extends('layouts.app')

@section('content')
<h3>Tambah Penjualan Tas</h3>

<form action="{{ route('penjualanTas.store') }}" method="POST">
    @csrf
    <label>Tanggal Penjualan</label>
    <input type="date" name="tanggal_penjualan"><br>

    <label>Nama Pembeli</label>
    <input type="text" name="nama_pembeli"><br>

    <label>Jenis Tas</label>
    <input type="text" name="jenis_tas"><br>

    <label>Jumlah</label>
    <input type="number" name="jumlah"><br>

    <label>Total Harga</label>
    <input type="number" name="total_harga"><br>

    <button type="submit">Simpan</button>
</form>
@endsection
