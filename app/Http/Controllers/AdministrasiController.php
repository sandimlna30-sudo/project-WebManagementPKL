<?php

namespace App\Http\Controllers;

use App\Models\Administrasi;
use Illuminate\Http\Request;

class AdministrasiController extends Controller
{
    public function index()
    {
        $administrasi = Administrasi::with('pengguna')->orderBy('created_at', 'desc')->get();
        return view('administrasi.index', compact('administrasi'));
    }

    public function create()
    {
        return view('administrasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembayar' => 'required|string|max:100',
            'jenis_administrasi' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'total_biaya' => 'required|numeric|min:0',
            'status_pembayaran' => 'required|in:belum,sebagian,lunas',
            'keterangan' => 'nullable|string',
        ]);

        Administrasi::create([
            'nama_pembayar' => $request->nama_pembayar,
            'jenis_administrasi' => $request->jenis_administrasi,
            'tanggal' => $request->tanggal,
            'total_biaya' => $request->total_biaya,
            'status_pembayaran' => $request->status_pembayaran,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('administrasi.index')
            ->with('success', 'Data administrasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $administrasi = Administrasi::findOrFail($id);
        return view('administrasi.edit', compact('administrasi'));
    }

    public function update(Request $request, $id)
    {
        $administrasi = Administrasi::findOrFail($id);

        $request->validate([
            'nama_pembayar' => 'required|string|max:100',
            'jenis_administrasi' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'total_biaya' => 'required|numeric|min:0',
            'status_pembayaran' => 'required|in:belum,sebagian,lunas',
            'keterangan' => 'nullable|string',
        ]);

        $administrasi->update([
            'nama_pembayar' => $request->nama_pembayar,
            'jenis_administrasi' => $request->jenis_administrasi,
            'tanggal' => $request->tanggal,
            'total_biaya' => $request->total_biaya,
            'status_pembayaran' => $request->status_pembayaran,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('administrasi.index')
            ->with('success', 'Data administrasi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $administrasi = Administrasi::findOrFail($id);
        $administrasi->delete();

        return redirect()->route('administrasi.index')
            ->with('success', 'Data administrasi berhasil dihapus!');
    }
}