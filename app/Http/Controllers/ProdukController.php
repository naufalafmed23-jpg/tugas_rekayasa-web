<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::latest()->get();
        return view('admin.produks.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_edc' => 'required|unique:produks,kode_edc',
            'nama_edc' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'koneksi' => 'required|string|max:150',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'spesifikasi' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('uploads/produks', 'public');

        Produk::create([
            'kode_edc' => $request->kode_edc,
            'nama_edc' => $request->nama_edc,
            'merk' => $request->merk,
            'koneksi' => $request->koneksi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'spesifikasi' => $request->spesifikasi,
            'image' => 'storage/' . $path,
        ]);

        return redirect()->route('produks.index')->with('success', 'Data produk EDC ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produks.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kode_edc' => 'required|unique:produks,kode_edc,' . $produk->id,
            'nama_edc' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'koneksi' => 'required|string|max:150',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'spesifikasi' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['kode_edc', 'nama_edc', 'merk', 'koneksi', 'harga', 'stok', 'spesifikasi']);

        if ($request->hasFile('image')) {
            if (str_starts_with($produk->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $produk->image));
            }
            $path = $request->file('image')->store('uploads/produks', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $produk->update($data);

        return redirect()->route('produks.index')->with('success', 'Data produk EDC diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if (str_starts_with($produk->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $produk->image));
        }
        $produk->delete();

        return redirect()->route('produks.index')->with('success', 'Data produk EDC dihapus.');
    }

    public function exportPdf()
    {
        $produks = Produk::all();
        $pdf = Pdf::loadView('admin.produks.pdf', compact('produks'));
        return $pdf->download('laporan-produk-edc.pdf');
    }
}