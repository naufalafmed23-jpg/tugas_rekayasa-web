<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->get();
        return view('admin.artikels.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'penulis' => 'required|string|max:100',
            'isi' => 'required|string',
            'tanggal_terbit' => 'required|date',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('uploads/artikels', 'public');

        Artikel::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . time(),
            'kategori' => $request->kategori,
            'penulis' => $request->penulis,
            'isi' => $request->isi,
            'tanggal_terbit' => $request->tanggal_terbit,
            'image' => 'storage/' . $path,
        ]);

        return redirect()->route('artikels.index')->with('success', 'Artikel ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikels.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'penulis' => 'required|string|max:100',
            'isi' => 'required|string',
            'tanggal_terbit' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['judul', 'kategori', 'penulis', 'isi', 'tanggal_terbit']);
        $data['slug'] = Str::slug($request->judul) . '-' . $artikel->id;

        if ($request->hasFile('image')) {
            if (str_starts_with($artikel->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $artikel->image));
            }
            $path = $request->file('image')->store('uploads/artikels', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $artikel->update($data);
        return redirect()->route('artikels.index')->with('success', 'Artikel diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        if (str_starts_with($artikel->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $artikel->image));
        }
        $artikel->delete();
        return redirect()->route('artikels.index')->with('success', 'Artikel dihapus.');
    }
}