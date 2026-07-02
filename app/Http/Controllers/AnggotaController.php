<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\AnggotaExport;
use Maatwebsite\Excel\Facades\Excel;

class AnggotaController extends Controller
{
  
    public function index(Request $request)
    {
        $query = User::where('role', 'anggota');
        
        // Filter berdasarkan prodi (dari URL)
        if ($request->has('filter_prodi') && $request->filter_prodi != '') {
            $query->where('prodi', $request->filter_prodi);
        }
        
        // Search berdasarkan nama, email, NIM, atau prodi
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%")
                ->orWhere('prodi', 'like', "%{$search}%");
            });
        }
        
        $anggota = $query->paginate(5);
        
        // Kirim parameter search & filter ke view agar tetap dipertahankan di pagination
        $anggota->appends(request()->query());
        
        return view('anggota.index', compact('anggota'));
    }

    // Menampilkan form tambah anggota
    public function create()
    {
        return view('anggota.create');
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'nim' => 'nullable|numeric|digits_between:9,15',
            'prodi' => 'nullable|string',
            'no_hp' => 'nullable|numeric|digits_between:10,15',
        ], [
            'nim.numeric' => 'NIM harus berupa angka.',
            'nim.digits_between' => 'NIM harus terdiri dari 9 hingga 15 digit.',
            'no_hp.numeric' => 'Nomor HP harus berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 hingga 15 digit.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'anggota',
            'status_keanggotaan' => 'aktif',
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Menampilkan form edit anggota
    public function edit($id)
    {
        $anggota = User::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    // Update data anggota
    public function update(Request $request, $id)
    {
        $anggota = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'nim' => 'nullable|numeric|digits_between:9,15',
            'prodi' => 'nullable|string',
            'no_hp' => 'nullable|numeric|digits_between:10,15',
            'status_keanggotaan' => 'in:aktif,nonaktif',
        ], [
            'nim.numeric' => 'NIM harus berupa angka.',
            'nim.digits_between' => 'NIM harus terdiri dari 9 hingga 15 digit.',
            'no_hp.numeric' => 'Nomor HP harus berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 hingga 15 digit.',
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $anggota->password = bcrypt($request->password);
            $anggota->save();
        }

        $anggota->update($request->only(['name', 'email', 'nim', 'prodi', 'no_hp', 'status_keanggotaan']));
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    // Hapus anggota
    public function destroy($id)
    {
        $anggota = User::findOrFail($id);
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
    public function export()
    {
    return Excel::download(new AnggotaExport(), 'data_anggota.xlsx');
    }
}