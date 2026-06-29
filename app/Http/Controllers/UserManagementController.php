<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Guru;
use App\Models\Pembimbing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserManagementController extends Controller
{
    // Daftar semua user (pembimbing & guru)
    public function index()
    {
        $users = Pengguna::whereIn('role', ['pembimbing', 'guru'])
                         ->orderBy('created_at', 'desc')
                         ->get();
        return view('user_management.index', compact('users'));
    }

    // Form tambah user
    public function create()
    {
        return view('user_management.create');
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'password' => 'required|min:6',
            'role' => 'required|in:pembimbing,guru',
            'no_telp' => 'nullable|string|max:15',
        ]);

        // Buat user
        $user = Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_telp' => $request->no_telp,
        ]);

        // Buat data tambahan sesuai role
        if ($request->role == 'guru') {
            Guru::create([
                'id_pengguna' => $user->id_pengguna,
                'nip' => $request->nip,
                'sekolah' => $request->sekolah,
                'bidang_studi' => $request->bidang_studi,
            ]);
        } elseif ($request->role == 'pembimbing') {
            Pembimbing::create([
                'id_pengguna' => $user->id_pengguna,
                'jabatan' => $request->jabatan,
                'divisi' => $request->divisi,
                'perusahaan' => $request->perusahaan ?? 'PT Akara Natura Nusantara',
            ]);
        }

        return redirect()->route('user-management.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    // Form edit user
    public function edit($id)
    {
        $user = Pengguna::with(['guru', 'pembimbing'])->findOrFail($id);
        
        if (!in_array($user->role, ['pembimbing', 'guru'])) {
            abort(403, 'User tidak dapat diedit');
        }
        
        return view('user_management.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = Pengguna::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email,' . $id . ',id_pengguna',
            'username' => 'required|string|max:50|unique:pengguna,username,' . $id . ',id_pengguna',
            'no_telp' => 'nullable|string|max:15',
        ]);

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'no_telp' => $request->no_telp,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Update data tambahan sesuai role
        if ($user->role == 'guru') {
            $guru = Guru::where('id_pengguna', $user->id_pengguna)->first();
            if ($guru) {
                $guru->update([
                    'nip' => $request->nip,
                    'sekolah' => $request->sekolah,
                    'bidang_studi' => $request->bidang_studi,
                ]);
            }
        } elseif ($user->role == 'pembimbing') {
            $pembimbing = Pembimbing::where('id_pengguna', $user->id_pengguna)->first();
            if ($pembimbing) {
                $pembimbing->update([
                    'jabatan' => $request->jabatan,
                    'divisi' => $request->divisi,
                    'perusahaan' => $request->perusahaan,
                ]);
            }
        }

        return redirect()->route('user-management.index')
            ->with('success', 'User berhasil diupdate!');
    }

    // Hapus user
    public function destroy($id)
    {
        $user = Pengguna::findOrFail($id);
        
        // Hapus data terkait
        if ($user->role == 'guru') {
            Guru::where('id_pengguna', $user->id_pengguna)->delete();
        } elseif ($user->role == 'pembimbing') {
            Pembimbing::where('id_pengguna', $user->id_pengguna)->delete();
        }
        
        $user->delete();

        return redirect()->route('user-management.index')
            ->with('success', 'User berhasil dihapus!');
    }
}