<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $profils = Profil::all();
        return view('admin.profils.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profils.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:50',
            'email' => 'required|email',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/profils', 'public');
            $data['image'] = 'storage/' . $path;
        }

        Profil::create($data);
        return redirect()->route('profils.index')->with('success', 'Profil ditambahkan.');
    }

    public function edit(Profil $profil)
    {
        return view('admin.profils.edit', compact('profil'));
    }

    public function update(Request $request, Profil $profil)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:50',
            'email' => 'required|email',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            if ($profil->image && str_starts_with($profil->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $profil->image));
            }
            $path = $request->file('image')->store('uploads/profils', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $profil->update($data);
        return redirect()->route('profils.index')->with('success', 'Profil diperbarui.');
    }

    public function destroy(Profil $profil)
    {
        $profil->delete();
        return redirect()->route('profils.index')->with('success', 'Profil dihapus.');
    }
}