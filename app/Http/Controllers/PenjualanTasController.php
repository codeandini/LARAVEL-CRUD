<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PenjualanTas;

class PenjualanTasController extends Controller
{
    public function index()
    {
    $data = PenjualanTas::paginate(5);
    return view('penjualan_tas.index', compact('data'));
    }


    public function create()
    {
        return view('penjualan_tas.create');
    }

    public function store(Request $request)
    {
        PenjualanTas::create($request->all());
        return redirect()->route('penjualanTas.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = PenjualanTas::findOrFail($id);
        return view('penjualan_tas.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = PenjualanTas::findOrFail($id);

        $item->tanggal       = $request->tanggal;
        $item->nama_pembeli  = $request->nama_pembeli;
        $item->jenis_tas     = $request->jenis_tas;
        $item->jumlah        = $request->jumlah;
        $item->harga_satuan  = $request->harga_satuan;
        $item->total_harga   = $request->jumlah * $request->harga_satuan;

        $item->save();

        return redirect()->route('penjualanTas.index')->with('success', 'Data berhasil diupdate!');
    }


    public function destroy($id)
    {
        PenjualanTas::destroy($id);
        return redirect()->route('penjualanTas.index')->with('success', 'Data berhasil dihapus!');
    }
}
