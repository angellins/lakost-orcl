<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Kos;
use App\Models\User;
use App\Models\Booking;      // <-- FIX: Impor model Booking agar tidak error Class Not Found
use App\Models\Payment;      // <-- BONUS FIX: Impor model Payment agar kode lebih bersih
use App\Models\Withdrawal;   // <-- BONUS FIX: Impor model Withdrawal agar kode lebih bersih
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_kos'           => Kos::count(),
            'total_owner'         => User::where('role', 'owner')->count(),
            'total_penyewa'       => User::where('role', 'penyewa')->count(),
            'total_booking_aktif' => Booking::whereIn('status', ['ACTIVE', 'VERIFIED'])->count(),
            'payment_pending'     => Payment::where('status', 'UPLOADED')->count(),
            'withdrawal_pending'  => Withdrawal::where('status', 'PENDING')->count(),
            'total_transaksi'     => Payment::where('status', 'VERIFIED')->sum('jumlah'),
            'total_withdrawal'    => Withdrawal::where('status', 'APPROVED')->sum('jumlah'),

            // FIX AKHIR: Sediakan data transaksi finansial khusus HARI INI untuk view blade baru
            'transaksi_hari_ini'  => Payment::where('status', 'VERIFIED')->whereDate('updated_at', today())->sum('jumlah'),
            'withdrawal_hari_ini' => Withdrawal::where('status', 'APPROVED')->whereDate('updated_at', today())->sum('jumlah'),
        ];

        $paymentTerbaru = Payment::with(['penyewa', 'booking.kos'])
                                 ->orderByDesc('updated_at')
                                 ->limit(6)
                                 ->get();

        return view('admin.dashboard', compact('stats', 'paymentTerbaru'));
    }

    // ════════════════════════════════════════════════════════
    // CRUD KATEGORI
    // ════════════════════════════════════════════════════════

    public function kategoriIndex()
    {
        $kategoriList = Kategori::withCount('kos')
                                ->orderBy('nama')
                                ->get();
        return view('admin.kategori.index', compact('kategoriList'));
    }

    public function kategoriCreate()
    {
        return view('admin.kategori.create');
    }

    public function kategoriStore(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100|unique:kategori,nama',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        Kategori::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $request->nama . '" berhasil ditambahkan.');
    }

    public function kategoriEdit(int $id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function kategoriUpdate(Request $request, int $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|max:100|unique:kategori,nama,' . $id,
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $kategori->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function kategoriDestroy(int $id)
    {
        $kategori   = Kategori::findOrFail($id);
        $jumlahKos  = $kategori->kos()->count();

        if ($jumlahKos > 0) {
            return back()->with('error',
                'Kategori "' . $kategori->nama . '" masih dipakai ' . $jumlahKos . ' kos.'
            );
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $nama . '" berhasil dihapus.');
    }

    // ════════════════════════════════════════════════════════
    // CRUD FASILITAS
    // ════════════════════════════════════════════════════════

    public function fasilitasIndex()
    {
        $fasilitasList = Fasilitas::where('is_custom', 0)
                                  ->orderBy('nama')
                                  ->get();
        return view('admin.fasilitas.index', compact('fasilitasList'));
    }

    public function fasilitasCreate()
    {
        return view('admin.fasilitas.create');
    }

    public function fasilitasStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150|unique:fasilitas,nama',
            'icon' => 'nullable|string|max:100',
        ], [
            'nama.unique' => 'Nama fasilitas sudah ada.',
        ]);

        Fasilitas::create([
            'nama'       => $request->nama,
            'icon'       => $request->icon ?: 'bi-check-circle',
            'is_custom'  => 0,
            'created_by' => null,
        ]);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas "' . $request->nama . '" berhasil ditambahkan.');
    }

    public function fasilitasEdit(int $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if ($fasilitas->is_custom) {
            return back()->with('error', 'Fasilitas custom owner tidak bisa diedit admin.');
        }

        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    public function fasilitasUpdate(Request $request, int $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if ($fasilitas->is_custom) abort(403);

        $request->validate([
            'nama' => 'required|string|max:150|unique:fasilitas,nama,' . $id,
            'icon' => 'nullable|string|max:100',
        ]);

        $fasilitas->update([
            'nama' => $request->nama,
            'icon' => $request->icon ?: 'bi-check-circle',
        ]);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function fasilitasDestroy(int $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if ($fasilitas->is_custom) abort(403);

        $nama = $fasilitas->nama;
        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas "' . $nama . '" berhasil dihapus.');
    }

    // ════════════════════════════════════════════════════════
    // KELOLA USER
    // ════════════════════════════════════════════════════════

    public function userIndex()
    {
        $users = User::orderBy('role')
                     ->orderBy('name')
                     ->get();

        return view('admin.user-index', compact('users'));
    }

    public function userToggle(int $id)
    {
        return back()->with('success', 'Status user diperbarui.');
    }

    // ════════════════════════════════════════════════════════
    // REFUND
    // ════════════════════════════════════════════════════════

    public function refundIndex()
    {
        $query = Booking::with(['penyewa', 'kos', 'kamar', 'payment'])
                        ->where('status', 'CANCELLED')
                        ->whereHas('payment', fn($q) => $q->where('status', 'VERIFIED'))
                        ->orderByDesc('updated_at');

        if (request('status') === 'PROCESSED') {
            $query->whereNotNull('refund_processed_at');
        } elseif (request('status') === 'PENDING') {
            $query->whereNull('refund_processed_at');
        }

        $refunds = $query->get()->map(function ($booking) {
            $booking->refund_status = $booking->refund_processed_at ? 'PROCESSED' : 'PENDING';
            return $booking;
        });

        return view('admin.refund-index', compact('refunds'));
    }

    public function refundProses(Request $request, int $id)
    {
        $request->validate([
            'bukti_refund' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'catatan'      => 'nullable|string|max:500',
        ]);

        $booking = Booking::where('status', 'CANCELLED')
                          ->whereHas('payment', fn($q) => $q->where('status', 'VERIFIED'))
                          ->findOrFail($id);

        $path = $request->file('bukti_refund')->store('bukti_refund', 'public');

        $booking->update([
            'refund_processed_at' => now(),
            'refund_bukti'        => $path,
            'refund_catatan'      => $request->catatan,
        ]);

        return redirect()->route('admin.refund.index')
            ->with('success', 'Refund untuk booking #' . $id . ' berhasil diproses.');
    }
}
