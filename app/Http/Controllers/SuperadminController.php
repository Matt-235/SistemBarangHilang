<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    public function dashboard()
    {
        $total_users = User::count();
        $total_laporans = Laporan::count();
        $total_logs = LogAktivitas::count();

        return view('superadmin.dashboard', compact('total_users', 'total_laporans', 'total_logs'));
    }

    public function userIndex()
    {
        $users = User::latest()->paginate(15);
        return view('superadmin.users.index', compact('users'));
    }

    public function userCreate()
    {
        return view('superadmin.users.create');
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim_nidn' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nomor_telepon' => 'nullable|string|max:255',
            'role' => 'required|in:user,admin,superadmin',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Tambah User',
            'detail_aktivitas' => 'Menambahkan user baru: ' . $validated['nama'],
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        return view('superadmin.users.edit', compact('user'));
    }

    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim_nidn' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'nomor_telepon' => 'nullable|string|max:255',
            'role' => 'required|in:user,admin,superadmin',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Edit User',
            'detail_aktivitas' => 'Mengedit data user: ' . $user->nama,
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function userDestroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $user->nama;
        $user->delete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Hapus User',
            'detail_aktivitas' => 'Menghapus user: ' . $nama,
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil dihapus.');
    }

    public function logIndex()
    {
        $logs = LogAktivitas::with('user')->latest('waktu')->paginate(20);
        return view('superadmin.logs', compact('logs'));
    }
}
