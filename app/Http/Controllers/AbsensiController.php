<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    // Admin: menampilkan semua data absensi
    public function index()
    {
        $absensis = Absensi::with(['user', 'jadwal'])->orderBy('created_at', 'desc')->get();
        return view('absensi.index', compact('absensis'));
    }

    // Anggota: form absensi (tampilkan daftar jadwal)
    public function create()
    {
        $jadwals = Jadwal::where('tanggal', '>=', date('Y-m-d'))->orderBy('tanggal', 'asc')->get();
        return view('absensi.create', compact('jadwals'));
    }

    // Anggota: simpan absensi
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        // Cek apakah sudah absen untuk jadwal ini
        $sudahAbsen = Absensi::where('user_id', auth()->id())
            ->where('jadwal_id', $request->jadwal_id)
            ->exists();

        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi untuk kegiatan ini.');
        }

        Absensi::create([
            'user_id' => auth()->id(),
            'jadwal_id' => $request->jadwal_id,
            'waktu_absen' => now(),
            'status' => $request->status,
        ]);

        return redirect()->route('absensi.riwayat')->with('success', 'Absensi berhasil disimpan.');
    }

    // Anggota: melihat riwayat absensi pribadi
    public function riwayat()
    {
        $absensis = Absensi::where('user_id', auth()->id())
            ->with('jadwal')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('absensi.riwayat', compact('absensis'));
    }
        // Menampilkan form edit absensi
    public function edit($id)
    {
        $absensi = Absensi::with(['user', 'jadwal'])->findOrFail($id);
        $jadwals = Jadwal::orderBy('tanggal', 'asc')->get();
        return view('absensi.edit', compact('absensi', 'jadwals'));
    }

    // Update data absensi
    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'jadwal_id' => 'required|exists:jadwals,id',
        ]);
        
        $absensi->update([
            'status' => $request->status,
            'jadwal_id' => $request->jadwal_id,
        ]);
        
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    // Hapus data absensi
    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();
        
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus.');
    }
}