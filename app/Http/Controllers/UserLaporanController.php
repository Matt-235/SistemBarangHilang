<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserLaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::where('id_user', auth()->id())
            ->latest('tanggal_upload')
            ->paginate(10);
            
        return view('user.dashboard', compact('laporans'));
    }

    public function create()
    {
        return view('user.laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|in:hilang,ditemukan',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_kejadian' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kontak' => 'required|string|max:255',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('laporan_fotos', 'public');
        }

        $validated['id_user'] = auth()->id();
        $validated['status'] = 'pending';

        $laporan = Laporan::create($validated);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Membuat Laporan',
            'detail_aktivitas' => 'Membuat laporan baru: ' . $laporan->nama_barang,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Laporan berhasil dibuat dan menunggu validasi admin.');
    }

    public function edit($id)
    {
        $laporan = Laporan::where('id_laporan', $id)->where('id_user', auth()->id())->firstOrFail();

        if ($laporan->status !== 'pending') {
            return redirect()->route('user.dashboard')->with('error', 'Hanya laporan berstatus pending yang dapat diedit.');
        }

        return view('user.laporan.edit', compact('laporan'));
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::where('id_laporan', $id)->where('id_user', auth()->id())->firstOrFail();

        if ($laporan->status !== 'pending') {
            return redirect()->route('user.dashboard')->with('error', 'Hanya laporan berstatus pending yang dapat diedit.');
        }

        $validated = $request->validate([
            'jenis_laporan' => 'required|in:hilang,ditemukan',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_kejadian' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kontak' => 'required|string|max:255',
        ]);

        if ($request->hasFile('foto')) {
            if ($laporan->foto) {
                Storage::disk('public')->delete($laporan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('laporan_fotos', 'public');
        }

        $laporan->update($validated);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Mengupdate Laporan',
            'detail_aktivitas' => 'Mengupdate laporan: ' . $laporan->nama_barang,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Laporan berhasil diupdate.');
    }

    public function destroy($id)
    {
        $laporan = Laporan::where('id_laporan', $id)->where('id_user', auth()->id())->firstOrFail();

        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $nama_barang = $laporan->nama_barang;
        $laporan->delete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Menghapus Laporan',
            'detail_aktivitas' => 'Menghapus laporan: ' . $nama_barang,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Laporan berhasil dihapus.');
    }
}
