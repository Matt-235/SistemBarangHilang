<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Laporan::with('user')->latest('tanggal_upload');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan nama pelapor atau nama barang
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('nama', 'like', '%' . $search . '%');
                  });
            });
        }

        // Paginasi hasil
        $laporans = $query->paginate(15);

        // Total untuk masing-masing status
        $total_pending = Laporan::where('status', 'pending')->count();
        $total_validasi = Laporan::where('status', 'validasi')->count();
        $total_selesai = Laporan::where('status', 'selesai')->count();

        return view('admin.dashboard', compact('laporans', 'total_pending', 'total_validasi', 'total_selesai'));
    }

    public function updateStatus(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,validasi,selesai',
        ]);

        $status_lama = $laporan->status;
        $laporan->update(['status' => $validated['status']]);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'pengguna' => auth()->user()->nama,
            'aktivitas' => 'Ubah Status Laporan',
            'detail_aktivitas' => "Mengubah status laporan #{$laporan->id_laporan} dari {$status_lama} menjadi {$validated['status']}",
        ]);

        return back()->with('success', 'Status laporan berhasil diubah.');
    }
}