<!-- resources/views/admin/produks/pdf.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Produk EDC</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; }
    </style>
</head>
<body>
    <h3 align="center">LAPORAN DATA PRODUK MESIN EDC</h3>
    <table>
        <thead>
            <tr><th>No</th><th>Kode</th><th>Nama EDC</th><th>Merk</th><th>Koneksi</th><th>Harga</th><th>Stok</th></tr>
        </thead>
        <tbody>
            @foreach($produks as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td><td>{{ $p->kode_edc }}</td><td>{{ $p->nama_edc }}</td>
                <td>{{ $p->merk }}</td><td>{{ $p->koneksi }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td><td>{{ $p->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>