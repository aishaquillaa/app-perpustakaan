<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Tambah Anggota</title>
        <style>
            body {
                font-family: sans-serif;
                margin: 40px;
                max-width: 500px;
            }
            label {
                display: block;
                margin-top: 12px;
                font-weight: bold;
            }
            input, select, textarea {
                width: 100%;
                padding: 6px;
                margin-top: 4px;
                box-sizing: border-box;
            }
            .error{
                color: #b91c9c;
                font-size: 14px;
                margin-top: 4px;
            }
            .btn {
                margin-top: 20px;
                padding: 8px 16px;
                background: #2563eb;
                color: #fff;
                border: none;
                border radius: 4px;
                cursor: pointer;
            }
            </style>
    </head>
    <body>
        <h1>Tambah Anggota</h1>
        <p>
            <a href="{{ route('members.index') }}">&larr; Kembali ke Daftar Anggota</a>
        </p>
        <form action="{{ route('members.store') }}" method="POST">
            @csrf
            <label for="name">Nama:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" value="{{ old('nim') }}">
            @error('nim')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="no_telp">Nomor Telepon:</label>
            <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp') }}">
            @error('no_telp')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="">Pilih Status</option>
                <option value="aktif" @selected(old('status', 'aktif') == 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status') == 'nonaktif')>Nonaktif</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn">Simpan</button>
        </form>
        </body>
</html>