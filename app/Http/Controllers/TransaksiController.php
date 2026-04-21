<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::all();

        $masuk = Transaksi::where('jenis', 'masuk')->sum('jumlah');
        $keluar = Transaksi::where('jenis', 'keluar')->sum('jumlah');

        $saldo = $masuk - $keluar;

        return view('transaksi.index', compact('data', 'saldo'));
    }

    public function create()
    {
        return view('transaksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|integer',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date'
        ]);

        Transaksi::create($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Transaksi::findOrFail($id);
        return view('transaksi.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|integer',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date'
        ]);

        $data = Transaksi::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Transaksi::findOrFail($id);
        $data->delete();

        return redirect()->route('transaksi.index')->with('success', 'Data berhasil dihapus');
    }
}