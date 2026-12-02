<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Jurusan</title>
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
        .form-box {
            border: 1px solid #999;
            padding: 18px;
            max-width: 520px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 16px;
        }
        input[type="text"],
        select,
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 8px 10px;
            border: 1px solid #aaa;
            border-radius: 4px;
            font-family: inherit;
            font-size: 16px;
        }
        textarea {
            min-height: 90px;
            resize: vertical;
        }
        .error-text {
            color: #c00;
            font-size: 14px;
            margin: 4px 0 0 0;
        }
        .form-actions {
            margin-top: 18px;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        button[type="submit"] {
            background-color: #e4e4e4;
            border: 1px solid #888;
            border-radius: 4px;
            padding: 8px 18px;
            font-family: inherit;
            font-size: 16px;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #d8d8d8;
        }
        a {
            color: #0000ee;
            text-decoration: underline;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>
    <p class="subtitle">Silakan ubah data jurusan pada form berikut.</p>

    <div class="form-box">
        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode">Kode Jurusan</label>
                <input type="text" id="kode" name="kode" value="{{ old('kode', $jurusan->kode) }}">
                @error('kode')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Jurusan</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $jurusan->nama) }}">
                @error('nama')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="jenjang">Jenjang</label>
                @php $selectedJenjang = old('jenjang', $jurusan->jenjang); @endphp
                <select id="jenjang" name="jenjang">
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="S1" {{ $selectedJenjang === 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ $selectedJenjang === 'S2' ? 'selected' : '' }}>S2</option>
                    <option value="S3" {{ $selectedJenjang === 'S3' ? 'selected' : '' }}>S3</option>
                </select>
                @error('jenjang')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="akreditasi">Akreditasi</label>
                @php $selectedAkreditasi = old('akreditasi', $jurusan->akreditasi); @endphp
                <select id="akreditasi" name="akreditasi">
                    <option value="">-- Pilih Akreditasi --</option>
                    <option value="Unggul" {{ $selectedAkreditasi === 'Unggul' ? 'selected' : '' }}>Unggul</option>
                    <option value="Terakreditasi" {{ $selectedAkreditasi === 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
                </select>
                @error('akreditasi')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('jurusan.index') }}">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>