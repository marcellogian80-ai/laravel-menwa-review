<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\PengumumanView;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PengumumanController extends Controller
{
    // Admin: daftar pengumuman dengan pagination & search
    public function index(Request $request)
    {
        $query = Pengumuman::with('views.user')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                  ->orWhere('isi', 'LIKE', "%{$search}%");
            });
        }

        $pengumumans = $query->paginate(5);
        $pengumumans->appends(request()->query());

        return view('pengumuman.index', compact('pengumumans'));
    }

    // Anggota: daftar pengumuman dengan pagination, filter, & catat view
    public function userIndex(Request $request)
    {
        $sort = $request->get('sort', 'terbaru');

        $query = Pengumuman::query();

        if ($sort === 'terlama') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $pengumuman = $query->paginate(5);
        $pengumuman->appends([
            'sort' => $sort
        ]);

        if (auth()->check() && auth()->user()->role == 'anggota') {
            foreach ($pengumuman as $p) {
                PengumumanView::firstOrCreate(
                    [
                        'pengumuman_id' => $p->id,
                        'user_id' => auth()->id()
                    ],
                    [
                        'viewed_at' => now()
                    ]
                );
            }
        }

        return view('pengumuman.user_index', compact('pengumuman', 'sort'));
    }

    public function create()
    {
        return view('pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ], [
            'judul.required' => 'Upss! Judul belum diisi nih!',
            'judul.max' => 'Upss! Judul maksimal 255 karakter.',
            'isi.required' => 'Upss! Isi pengumuman belum diisi!',
        ]);

        Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ], [
            'judul.required' => 'Upss! Judul belum diisi nih!',
            'judul.max' => 'Upss! Judul maksimal 255 karakter.',
            'isi.required' => 'Upss! Isi pengumuman belum diisi!',
        ]);

        $pengumuman->update($request->all());
        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    // Export PDF
    public function export(Request $request)
    {
        $query = Pengumuman::with('views', 'user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        $pengumumans = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('pengumuman.pdf', compact('pengumumans'));
        return $pdf->download('daftar_pengumuman.pdf');
    }
}