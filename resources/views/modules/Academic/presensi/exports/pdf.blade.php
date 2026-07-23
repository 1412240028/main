<!DOCTYPE html>
<html>
<head>
    <title>Rekap Presensi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Rekap Presensi</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Mata Kuliah</th>
                <th>Kelas</th>
                <th>Mahasiswa</th>
                <th>NIM</th>
                <th>Status</th>
                <th>Metode</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->sesiPresensi->tanggal->format('d/m/Y') }}</td>
                <td>{{ $row->sesiPresensi->jadwal->mataKuliah->nama }}</td>
                <td>{{ $row->sesiPresensi->jadwal->kelas->nama_kelas }}</td>
                <td>{{ $row->mahasiswa->nama }}</td>
                <td>{{ $row->mahasiswa->nim }}</td>
                <td>{{ $row->status }}</td>
                <td>{{ $row->metode }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
