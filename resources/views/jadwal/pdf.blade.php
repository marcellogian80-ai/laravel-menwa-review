<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Jadwal</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { color: #065f46; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #555; }
    </style>
</head>
<body>
    <h1>Daftar Jadwal Kegiatan MENWA YON-V</h1>
    <p style="text-align:center;">Per tanggal: {{ date('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Tempat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $index => $j)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $j->nama_kegiatan }}</td>
                <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                <td>{{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }}</td>
                <td>{{ $j->tempat }}</td>
                <td>
                    @php
                        $today = \Carbon\Carbon::now()->startOfDay();
                        $jadwalDate = \Carbon\Carbon::parse($j->tanggal)->startOfDay();
                    @endphp
                    @if($jadwalDate < $today)
                        ✅ Terlaksana
                    @else
                        ⏳ Belum Terlaksana
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak dari Sistem Informasi MENWA YON-V Batalyon-5</p>
    </div>
</body>
</html>