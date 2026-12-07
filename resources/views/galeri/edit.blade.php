{{-- resources/views/galeri/edit.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Galeri - PT Maha Mitra Sejati</title>
</head>
<body>
    <h2>Edit Foto Galeri — PT Maha Mitra Sejati</h2>
    <a href="{{ route('admin.galeri.index') }}">Kembali</a>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <p>
            <label>Judul</label><br>
            <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" required>
        </p>
        <p>
            <label>Foto Saat Ini</label><br>
            <img src="{{ asset('storage/' . $galeri->gambar) }}" width="100" alt=""><br>
            <input type="file" name="gambar" accept="image/*">
        </p>
        <p>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="3" cols="40">{{ old('keterangan', $galeri->keterangan) }}</textarea>
        </p>
        <button type="submit">Perbarui</button>
    </form>
</body>
</html>