<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class JadwalController extends Controller
{
    // Admin: menampilkan semua jadwal
    public function index(Request $request)
{
    $query = Jadwal::query();

    // Pencarian berdasarkan nama kegiatan atau tempat
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('tempat', 'like', "%{$search}%");
        });
    }

    // Pagination 5 data per halaman
    $jadwals = $query->orderBy('tanggal', 'asc')->paginate(5);

    // Pertahankan parameter search di pagination
    $jadwals->appends(request()->query());

    return view('jadwal.index', compact('jadwals'));
}

    // Anggota: menampilkan jadwal (read only)
   public function userIndex(Request $request)
    {
        $query = Jadwal::query();

        // Filter berdasarkan status 
        if ($request->has('filter') && $request->filter != '') {
            $today = now()->startOfDay();
            if ($request->filter == 'terlaksana') {
                $query->whereDate('tanggal', '<', $today);
            } elseif ($request->filter == 'belum_terlaksana') {
                $query->whereDate('tanggal', '>=', $today);
            }
        }

        // Pagination 5 data per halaman
        $jadwals = $query->orderBy('tanggal', 'asc')->paginate(5);

        // Pertahankan parameter filter di pagination
        $jadwals->appends(request()->query());

        return view('jadwal.user_index', compact('jadwals'));
    }

    public function create()
    {
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'tempat' => 'required|string|max:255',
        ]);

        Jadwal::create($request->all());
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'tempat' => 'required|string|max:255',
        ]);

        $jadwal->update($request->all());
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function export()
    {
        $jadwals = Jadwal::orderBy('tanggal', 'asc')->get();
        $pdf = Pdf::loadView('jadwal.pdf', compact('jadwals'));
        return $pdf->download('daftar_jadwal.pdf');
    }
}