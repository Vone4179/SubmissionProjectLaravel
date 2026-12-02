<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jurusan</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 24px;
            color: #111;
        }
        h1 {
            margin: 0 0 10px 0;
            font-size: 32px;
        }
        p.subtitle {
            margin: 0 0 16px 0;
            font-size: 16px;
        }
        .alert-success {
            background-color: #e4f5e4;
            border: 1px solid #96c996;
            color: #1e561e;
            padding: 12px 14px;
            border-radius: 4px;
            margin-bottom: 18px;
            max-width: 780px;
        }
        .top-actions {
            margin-bottom: 14px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 780px;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #888;
            padding: 8px 12px;
            text-align: left;
            font-size: 16px;
        }
        th {
            
            font-weight: bold;
        }
        a {
            color: #0000ee;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Data Jurusan</h1>
    <p class="subtitle">Daftar data jurusan yang tersimpan.</p>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="top-actions">
        <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Jurusan</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->jenjang }}</td>
                    <td>{{ $jurusan->akreditasi }}</td>
                    <td>{{ $jurusan->keterangan }}</td>
                    <td><a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data jurusan: {{ $jurusans->count() }}</p>
</body>
</html>