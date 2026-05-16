<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenyewaController extends Controller
{
    // ============================================================
    // DASHBOARD / KATALOG PENYEWA
    // ============================================================

    /**
     * Tampilkan katalog kos yang tersedia
     */
    public function dashboard(Request $request)
    {
        $penyewa = Auth::user();

        $query = Kos::tersedia()->with('owner');

        // Filter pencarian (opsional)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kos', 'LIKE', '%' . $search . '%')
                  ->orWhere('alamat', 'LIKE', '%' . $search . '%');
            });
        }

        // Filter harga (opsional)
        if ($request->filled('harga_max')) {
            $query->where('harga_per_bulan', '<=', $request->harga_max);
        }

        $kosList = $query->orderBy('created_at', 'desc')->get();

        return view('penyewa.dashboard', compact('kosList', 'penyewa'));
    }

    /**
     * Detail kos untuk penyewa
     */
    public function showKos(Kos $kos)
    {
        // Penyewa hanya bisa lihat kos yang tersedia
        if ($kos->status !== 'tersedia') {
            return redirect()->route('penyewa.dashboard')
                ->with('error', 'Kos ini sudah tidak tersedia.');
        }

        return view('penyewa.detail', compact('kos'));
    }
}
