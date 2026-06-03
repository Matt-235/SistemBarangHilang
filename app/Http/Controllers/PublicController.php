<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with('user')
            ->where('status', 'validasi');

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%');

            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER KATEGORI
        |--------------------------------------------------------------------------
        */

        if ($request->filled('kategori')) {

            $query->where('kategori', $request->kategori);

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS LAPORAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('jenis')) {

            $query->where('jenis_laporan', $request->jenis);

        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $laporans = $query
            ->latest('tanggal_upload')
            ->paginate(12)
            ->withQueryString();

        return view('welcome', compact('laporans'));
    }

    public function show($id)
    {
        $laporan = Laporan::with('user')
            ->findOrFail($id);

        return view('laporan.show', compact('laporan'));
    }
}