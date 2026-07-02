<x-app-layout>
    <x-slot name="header">Data Anggota</x-slot>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                
                <div class="relative z-10">
                    <div class="flex flex-wrap items-center justify-between gap-6">
                        <div>
                            <h1 class="text-3xl font-black text-white tracking-tight">Data Anggota</h1>
                            <p class="text-emerald-100/80 mt-1 font-medium">Kelola personel aktif Resimen Mahasiswa Batalyon-5</p>
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-3">
                            <form method="GET" action="{{ route('anggota.index') }}" id="searchForm" class="flex items-center">
                                <div class="relative flex items-center">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input type="text" name="search" id="searchInput" 
                                           placeholder="Cari nama atau NIM..." 
                                           value="{{ request('search') }}"
                                           class="w-48 sm:w-56 md:w-64 pl-9 pr-3 py-2.5 rounded-l-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all text-slate-700 text-sm">
                                    
                                    <button type="submit" id="searchButton" 
                                            class="px-4 py-2.5 bg-gradient-to-r from-amber-500 to-yellow-500 text-white rounded-r-xl hover:from-amber-600 hover:to-yellow-600 transition-all duration-300 shadow-md hover:shadow-lg flex items-center gap-1 text-sm font-bold shrink-0">
                                        <i data-lucide="search" class="w-4 h-4"></i>
                                        Cari
                                    </button>
                                </div>
                                @if(request('filter_prodi'))
                                    <input type="hidden" name="filter_prodi" value="{{ request('filter_prodi') }}">
                                @endif
                            </form>

                            <a href="{{ route('anggota.create') }}" 
                               class="group px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg shadow-emerald-500/30 hover:from-emerald-600 hover:to-emerald-700 hover:shadow-emerald-500/40 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="user-plus" class="w-4 h-4 group-hover:rotate-12 transition-transform"></i>
                                Tambah
                            </a>
                            
                            <a href="{{ route('anggota.export') }}" 
                               class="group px-5 py-2.5 bg-gradient-to-r from-amber-400 to-yellow-400 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg shadow-amber-400/30 hover:from-amber-500 hover:to-yellow-500 hover:shadow-amber-400/40 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform"></i>
                                Export
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <div class="flex flex-wrap gap-3">
                    @php
                        $prodiStats = App\Models\User::where('role', 'anggota')
                            ->selectRaw('prodi, count(*) as total')
                            ->groupBy('prodi')
                            ->orderBy('total', 'desc')
                            ->get();
                        $currentProdi = request('filter_prodi');
                    @endphp
                    
                    <button data-prodi="" class="filter-prodi px-4 py-2 rounded-full text-sm font-bold transition-all border {{ !$currentProdi ? 'bg-emerald-600 text-white shadow-md border-emerald-600' : 'bg-white/80 text-emerald-700 border-emerald-200 hover:bg-emerald-600 hover:text-white' }}">
                        Semua ({{ App\Models\User::where('role', 'anggota')->count() }})
                    </button>
                    
                    @foreach($prodiStats as $stat)
                        @if($stat->prodi)
                        <button data-prodi="{{ $stat->prodi }}" class="filter-prodi px-4 py-2 rounded-full text-sm font-bold transition-all border {{ $currentProdi === $stat->prodi ? 'bg-emerald-600 text-white shadow-md border-emerald-600' : 'bg-white/80 text-emerald-700 border-emerald-200 hover:bg-emerald-600 hover:text-white' }}">
                            {{ $stat->prodi }} ({{ $stat->total }})
                        </button>
                        @endif
                    @endforeach
                </div>
            </div>

            @if(request('search') || request('filter_prodi'))
                <div class="flex items-center justify-between text-sm text-gray-600 mb-4 bg-white/60 backdrop-blur-sm px-4 py-2.5 rounded-xl border border-emerald-100">
                    <div>
                        <i data-lucide="info" class="w-4 h-4 inline mr-1 text-emerald-600"></i>
                        Menampilkan <strong>{{ $anggota->total() }}</strong> personel 
                        @if(request('filter_prodi')) dari prodi <strong>"{{ request('filter_prodi') }}"</strong>@endif
                        @if(request('search')) dengan kata kunci <strong>"{{ request('search') }}"</strong>@endif
                    </div>
                    <a href="{{ route('anggota.index') }}" class="text-xs text-red-600 hover:text-red-800 font-bold underline flex items-center gap-1">
                        <i data-lucide="rotate-ccw" class="w-3 h-3"></i> Reset Filter
                    </a>
                </div>
            @endif

            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Daftar Personel</h3>
                    </div>
                </div>
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full divide-y divide-emerald-100" id="anggota-table">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">NIM</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Prodi</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">No. HP</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-black text-emerald-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($anggota as $a)
                            <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all group">
                                <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $a->name }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $a->email }}</td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-600">{{ $a->nim ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600 prodi-cell">{{ $a->prodi ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $a->no_hp ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-black rounded-full {{ $a->status_keanggotaan == 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($a->status_keanggotaan) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('anggota.edit', $a->id) }}" class="p-2 bg-amber-100 rounded-xl text-amber-700 hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('anggota.destroy', $a->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-red-100 rounded-xl text-red-700 hover:bg-red-500 hover:text-white transition-all shadow-sm" onclick="return confirm('Yakin hapus anggota ini?')">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <i data-lucide="users" class="w-12 h-12 mx-auto mb-3 text-emerald-300"></i>
                                    <p class="font-bold">Tidak ada data anggota yang sesuai.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 flex justify-center">
                {{ $anggota->appends(request()->query())->links('pagination::tailwind') }}
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => { 
            // Render Lucide Icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons(); 
            }

            // Handler untuk input pencarian (Enter submit)
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            if (searchInput && searchForm) {
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        searchForm.submit();
                    }
                });
            }

            // Handler Filter Prodi (tetap mempertahankan query search jika ada)
            document.querySelectorAll('.filter-prodi').forEach(button => {
                button.addEventListener('click', function() {
                    const prodi = this.getAttribute('data-prodi');
                    let url = new URL(window.location.href);
                    
                    if (prodi === '') {
                        url.searchParams.delete('filter_prodi');
                    } else {
                        url.searchParams.set('filter_prodi', prodi);
                    }
                    
                    // Reset ke halaman 1 saat filter diubah
                    url.searchParams.set('page', 1);
                    window.location.href = url.toString();
                });
            });
        });
    </script>
</x-app-layout>