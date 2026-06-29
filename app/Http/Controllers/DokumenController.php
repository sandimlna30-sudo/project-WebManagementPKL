<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\Request;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumen = Dokumen::with('pengguna')->orderBy('created_at', 'desc')->get();
        return view('dokumen.index', compact('dokumen'));
    }

    public function create()
    {
        return view('dokumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:200',
            'jenis_dokumen' => 'required|string|max:50',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
            'keterangan' => 'nullable|string',
        ]);

        // Upload file
        $file = $request->file('file');
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads/dokumen'), $fileName);

        Dokumen::create([
            'nama_dokumen' => $request->nama_dokumen,
            'jenis_dokumen' => $request->jenis_dokumen,
            'file_path' => 'uploads/dokumen/' . $fileName,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupload!');
    }

    public function download($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        $filePath = public_path($dokumen->file_path);
        
        if (file_exists($filePath)) {
            return response()->download($filePath, $dokumen->nama_dokumen . '.pdf');
        }
        
        return redirect()->back()->with('error', 'File tidak ditemukan!');
    }

    public function destroy($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        $filePath = public_path($dokumen->file_path);
        
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        $dokumen->delete();
        
        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus!');
    }
}