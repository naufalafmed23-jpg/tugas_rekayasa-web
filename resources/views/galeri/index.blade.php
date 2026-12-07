{{-- resources/views/galeri/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri - PT Maha Mitra Sejati</title>
</head>
<body>
    <h2>Galeri — PT Maha Mitra Sejati</h2>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
    <a href="{{ route('admin.galeri.create') }}">+ Tambah Foto</a>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top:10px; width:100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Judul</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galeris as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ asset('storage/' . $item->gambar) }}" width="90" alt="{{ $item->judul }}"></td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.galeri.edit', $item->id) }}">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus foto ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" align="center">Belum ada foto galeri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>