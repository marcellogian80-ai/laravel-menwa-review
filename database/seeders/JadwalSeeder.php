<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;

class JadwalSeeder extends Seeder
{
    public function run()
    {
        $jadwals = [
            [
                'nama_kegiatan' => 'Latihan Rutin Mingguan',
                'deskripsi' => 'Latihan fisik dan kedisiplinan anggota',
                'tanggal' => '2026-06-25',
                'waktu_mulai' => '07:00:00',
                'waktu_selesai' => '10:00:00',
                'tempat' => 'Lapangan Kampus AKPRIND',
            ],
            [
                'nama_kegiatan' => 'SAR Merapi & Penghijauan',
                'deskripsi' => 'Kegiatan bakti sosial dan pelestarian lingkungan',
                'tanggal' => '2026-06-20',
                'waktu_mulai' => '06:00:00',
                'waktu_selesai' => '15:00:00',
                'tempat' => 'Lereng Merapi, Sleman',
            ],
            [
                'nama_kegiatan' => 'Latihan Menembak Dasar',
                'deskripsi' => 'Latihan menembak bagi anggota baru',
                'tanggal' => '2026-06-18',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '12:00:00',
                'tempat' => 'Lapangan Tembak Batalyon',
            ],
            [
                'nama_kegiatan' => 'Outbound & Pembinaan Karakter',
                'deskripsi' => 'Pembinaan mental dan kebersamaan',
                'tanggal' => '2026-06-15',
                'waktu_mulai' => '07:00:00',
                'waktu_selesai' => '17:00:00',
                'tempat' => 'Bumi Perkemahan Kaliurang',
            ],
            [
                'nama_kegiatan' => 'Rapat Koordinasi Pengurus',
                'deskripsi' => 'Rapat rutin pengurus MENWA',
                'tanggal' => '2026-06-28',
                'waktu_mulai' => '13:00:00',
                'waktu_selesai' => '15:00:00',
                'tempat' => 'Ruang Rapat AKPRIND',
            ],
            [
                'nama_kegiatan' => 'Donor Darah Menwa',
                'deskripsi' => 'Kegiatan sosial donor darah',
                'tanggal' => '2026-07-02',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '12:00:00',
                'tempat' => 'Kampus AKPRIND',
            ],
            [
                'nama_kegiatan' => 'Latihan Gabungan',
                'deskripsi' => 'Latihan gabungan dengan batalyon lain',
                'tanggal' => '2026-07-05',
                'waktu_mulai' => '06:00:00',
                'waktu_selesai' => '14:00:00',
                'tempat' => 'Lapangan TNI',
            ],
            [
                'nama_kegiatan' => 'Pendidikan Dasar (Diksar)',
                'deskripsi' => 'Pendidikan dasar bagi calon anggota',
                'tanggal' => '2026-07-10',
                'waktu_mulai' => '07:00:00',
                'waktu_selesai' => '16:00:00',
                'tempat' => 'Markas MENWA',
            ],
            [
                'nama_kegiatan' => 'Bhakti Sosial',
                'deskripsi' => 'Bhakti sosial di panti asuhan',
                'tanggal' => '2026-06-30',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '14:00:00',
                'tempat' => 'Panti Asuhan Yogyakarta',
            ],
            [
                'nama_kegiatan' => 'Lomba Lintas Wisata',
                'deskripsi' => 'Lomba lintas wisata antar anggota',
                'tanggal' => '2026-07-15',
                'waktu_mulai' => '05:00:00',
                'waktu_selesai' => '12:00:00',
                'tempat' => 'Kaliurang',
            ],
            [
                'nama_kegiatan' => 'Kualifikasi Mahir Menembak',
                'deskripsi' => 'Ujian kualifikasi menembak',
                'tanggal' => '2026-07-18',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '11:00:00',
                'tempat' => 'Lapangan Tembak',
            ],
            [
                'nama_kegiatan' => 'Rapat Evaluasi Bulanan',
                'deskripsi' => 'Evaluasi kegiatan bulan lalu',
                'tanggal' => '2026-07-20',
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '11:00:00',
                'tempat' => 'Ruang Rapat',
            ],
            [
                'nama_kegiatan' => 'Latihan Menembak Lanjutan',
                'deskripsi' => 'Latihan menembak tingkat lanjut',
                'tanggal' => '2026-07-22',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '13:00:00',
                'tempat' => 'Lapangan Tembak Batalyon',
            ],
            [
                'nama_kegiatan' => 'Pengabdian Masyarakat',
                'deskripsi' => 'Pengabdian masyarakat di desa binaan',
                'tanggal' => '2026-07-25',
                'waktu_mulai' => '06:00:00',
                'waktu_selesai' => '18:00:00',
                'tempat' => 'Desa Binaan MENWA',
            ],
            [
                'nama_kegiatan' => 'Upacara Peringatan HUT MENWA',
                'deskripsi' => 'Upacara peringatan hari jadi MENWA',
                'tanggal' => '2026-07-28',
                'waktu_mulai' => '06:00:00',
                'waktu_selesai' => '09:00:00',
                'tempat' => 'Lapangan Kampus',
            ],
        ];

        foreach ($jadwals as $jadwal) {
            Jadwal::create($jadwal);
        }
    }
}