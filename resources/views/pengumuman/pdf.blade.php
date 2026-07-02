<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Pengumuman</title>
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
    <h1>Daftar Pengumuman MENWA YON-V</h1>
    <p style="text-align:center;">Per tanggal: {{ date('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengirim</th>
                <th>Tanggal</th>
                <th>Dilihat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengumumans as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->judul }}</td>
                <td>{{ $p->user->name ?? 'Admin' }}</td>
                <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y H:i') }}</td>
                <td>{{ $p->views()->count() }} anggota</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak dari Sistem Informasi MENWA YON-V Batalyon-5</p>
    </div>
</body>
</html>