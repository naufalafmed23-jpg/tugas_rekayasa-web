<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeris.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'nama_merchant' => 'required|string|max:150',
            'lokasi' => 'required|string|max:255',
            'tanggal_pasang' => 'required|date',
            'keterangan' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('uploads/galeris', 'public');

        Galeri::create([
            'judul' => $request->judul,
            'nama_merchant' => $request->nama_merchant,
            'lokasi' => $request->lokasi,
            'tanggal_pasang' => $request->tanggal_pasang,
            'keterangan' => $request->keterangan,
            'image' => 'storage/' . $path,
        ]);

        return redirect()->route('galeris.index')->with('success', 'Galeri ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeris.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'nama_merchant' => 'required|string|max:150',
            'lokasi' => 'required|string|max:255',
            'tanggal_pasang' => 'required|date',
            'keterangan' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['judul', 'nama_merchant', 'lokasi', 'tanggal_pasang', 'keterangan']);

        if ($request->hasFile('image')) {
            if (str_starts_with($galeri->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $galeri->image));
            }
            $path = $request->file('image')->store('uploads/galeris', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $galeri->update($data);
        return redirect()->route('galeris.index')->with('success', 'Galeri diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        if (str_starts_with($galeri->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $galeri->image));
        }
        $galeri->delete();
        return redirect()->route('galeris.index')->with('success', 'Galeri dihapus.');
    }
}