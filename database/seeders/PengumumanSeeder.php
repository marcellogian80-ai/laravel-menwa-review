<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengumuman;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $pengumumans = [
            [
                'judul' => 'Pendaftaran Latihan Menembak',
                'isi' => 'Dibuka pendaftaran untuk latihan menembak pada tanggal 1 Juni 2026. Batas pendaftaran 25 Mei 2026.',
                'user_id' => 1, // asumsi admin dengan id=1
            ],
            [
                'judul' => 'Jadwal SAR Merapi Dirubah',
                'isi' => 'Dengan hormat, jadwal SAR Merapi yang semula tanggal 20 Mei diubah menjadi 25 Mei 2026.',
                'user_id' => 1,
            ],
            [
                'judul' => 'Pengumpulan Laporan Bulanan',
                'isi' => 'Seluruh anggota diwajibkan mengumpulkan laporan kegiatan bulanan paling lambat 30 Mei 2026.',
                'user_id' => 1,
            ],
            [
                'judul' => 'Outbound Batch 1',
                'isi' => 'Outbound akan dilaksanakan pada tanggal 10 Juni 2026. Registrasi dibuka hingga 5 Juni.',
                'user_id' => 1,
            ],
        ];

        foreach ($pengumumans as $pengumuman) {
            Pengumuman::create($pengumuman);
        }
    }
}