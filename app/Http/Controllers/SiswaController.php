<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware('role:koordinator');
    // }

    public function index()
    {
        $siswa = Siswa::with('pengguna')->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'password' => 'required|min:6',
            'nisn' => 'nullable|string|max:50',
            'asal_sekolah' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'kelas' => 'nullable|string|max:20',
        ]);

        // Create user
        $pengguna = Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        // Create siswa
        Siswa::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'jurusan' => $request->jurusan,
            'kelas' => $request->kelas,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $siswa = Siswa::with('pengguna')->findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    public function edit(string $id)
    {
        $siswa = Siswa::with('pengguna')->findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $pengguna = $siswa->pengguna;

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email,' . $pengguna->id_pengguna . ',id_pengguna',
            'username' => 'required|string|max:50|unique:pengguna,username,' . $pengguna->id_pengguna . ',id_pengguna',
            'nisn' => 'nullable|string|max:50',
            'asal_sekolah' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'kelas' => 'nullable|string|max:20',
        ]);

        // Update user
        $pengguna->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
        ]);

        if ($request->filled('password')) {
            $pengguna->update(['password' => Hash::make($request->password)]);
        }

        // Update siswa
        $siswa->update([
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'jurusan' => $request->jurusan,
            'kelas' => $request->kelas,
        ]);

        return redirect()->to('/siswa')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $pengguna = $siswa->pengguna;
        $siswa->delete();
        $pengguna->delete();

       return redirect()->to('/siswa')->with('success', 'Siswa berhasil ditambahkan');
    }
}