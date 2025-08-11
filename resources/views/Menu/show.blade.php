@extends('layouts.app')

@section('content')
    <h3>Detail Menu</h3>
    <p>Nama: {{ $menu->nama }}</p>
    <p>Harga: {{ $menu->harga }}</p>

    <form action="{{ route('admin.delete', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
        @csrf
        <button type="submit">Hapus</button>
    </form>

    <a href="{{ route('menu.index') }}">Kembali</a>
@endsection
