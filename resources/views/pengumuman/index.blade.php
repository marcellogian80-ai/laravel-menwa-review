<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <div class="flex justify-between items-center flex-wrap gap-4">
                        <div>
                            <h1 class="text-3xl font-black text-white tracking-tight">Pengumuman</h1>
                            <p class="text-emerald-100/80 mt-1 font-medium">Kelola informasi & pengumuman resmi Batalyon-5</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
    <!-- Tombol Export PDF -->
    <a href="{{ route('pengumuman.export', request()->query()) }}" class="group px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 flex items-center gap-2">
        <i data-lucide="file-text" class="w-4 h-4"></i>
        Export PDF
    </a>

    <!-- Tombol Buat Pengumuman -->
    <a href="{{ route('pengumuman.create') }}" class="group px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 flex items-center gap-2">
        <i data-lucide="bell-plus" class="w-4 h-4 group-hover:rotate-12 transition-transform"></i>
        Buat Pengumuman
    </a>
</div>
                    </div>
                </div>
            </div>

            <!-- ========== FORM PENCARIAN (SAMA DENGAN JADWAL) ========== -->
            <div class="mb-6">
                <form method="GET" action="{{ route('pengumuman.index') }}" id="searchForm" class="flex items-center gap-3">
                    <div class="relative flex-1 max-w-md">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                        <input type="text" name="search" id="searchInput"
                            placeholder="Cari judul atau isi pengumuman..."
                            value="{{ request('search') }}"
                            class="w-full pl-9 pr-3 py-2 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all text-slate-700 text-sm">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-yellow-500 text-black rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                        <i data-lucide="search" class="w-4 h-4 inline mr-1"></i> Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('pengumuman.index') }}" class="text-sm text-red-500 hover:text-red-700 font-bold">
                            <i data-lucide="x-circle" class="w-4 h-4 inline"></i> Reset
                        </a>
                    @endif
                </form>
                @if(request('search'))
                    <p class="text-sm text-gray-600 mt-2">
                        Menampilkan <strong>{{ $pengumumans->total() }}</strong> hasil pencarian untuk "<strong>{{ request('search') }}</strong>"
                    </p>
                @endif
            </div>
                      <!-- Tabel Pengumuman -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Daftar Pengumuman</h3>
                    </div>
                </div>
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Judul</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Pengirim</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Dilihat Oleh</th>
                                <th class="px-6 py-4 text-center text-xs font-black text-emerald-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($pengumumans as $pengumuman)
                            <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all group">
                                <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $pengumuman->judul }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $pengumuman->user->name ?? 'Admin' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ \Carbon\Carbon::parse($pengumuman->created_at)->format('d M Y H:i') }}</td>
                                
                                <!-- Kolom Dilihat Oleh -->
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    @php
                                        $viewers = $pengumuman->views()->with('user')->get();
                                        $totalViewers = $viewers->count();
                                        $totalMembers = App\Models\User::where('role', 'anggota')->count();
                                        $notViewed = $totalMembers - $totalViewers;
                                        $viewerNames = $viewers->pluck('user.name')->implode(', ');
                                    @endphp
                                    
                                    <div class="flex flex-col gap-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-green-600">{{ $totalViewers }}</span>
                                            <span class="text-xs text-gray-500">/ {{ $totalMembers }} anggota</span>
                                        </div>
                                        @if($viewerNames)
                                            <details class="text-xs text-gray-600 cursor-pointer hover:text-emerald-600 transition">
                                                <summary class="font-medium text-emerald-700">Lihat detail</summary>
                                                <ul class="mt-1 pl-4 list-disc list-inside">
                                                    @foreach($viewers as $view)
                                                        <li>{{ $view->user->name }} <span class="text-gray-400 text-[10px]">({{ \Carbon\Carbon::parse($view->viewed_at)->format('d M H:i') }})</span></li>
                                                    @endforeach
                                                    @if($notViewed > 0)
                                                        <li class="text-red-400 mt-1">
                                                            <span class="font-medium">{{ $notViewed }}</span> anggota belum melihat
                                                        </li>
                                                    @endif
                                                </ul>
                                            </details>
                                        @else
                                            <span class="text-xs text-red-400 italic">Belum ada yang melihat</span>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Aksi -->
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('pengumuman.edit', $pengumuman->id) }}" class="p-2 bg-amber-100 rounded-xl text-amber-700 hover:bg-amber-500 hover:text-white transition-all">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('pengumuman.destroy', $pengumuman->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-red-100 rounded-xl text-red-700 hover:bg-red-500 hover:text-white transition-all" onclick="return confirm('Yakin hapus pengumuman ini?')">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <i data-lucide="bell-off" class="w-12 h-12 mx-auto mb-3 text-emerald-300"></i>
                                    <p>Belum ada pengumuman. Silakan buat pengumuman pertama.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ========== PAGINATION (TENGAH, TANPA DUPLIKASI) ========== -->
            <div class="mt-6 flex justify-center">
                {{ $pengumumans->appends(request()->query())->links('pagination::tailwind') }}
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => { 
            if (typeof lucide !== 'undefined') {
                lucide.createIcons(); 
            }
        });

        // Saat tekan Enter, submit form
        document.getElementById('searchInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('searchForm').submit();
            }
        });
    </script>
</x-app-layout>