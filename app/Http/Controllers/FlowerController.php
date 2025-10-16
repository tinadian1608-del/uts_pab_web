<?php

namespace App\Http\Controllers;

use App\Models\Flower;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FlowerController extends Controller
{
    public function create()
    {
        return view('flowers.create');
    }

    public function store(Request $request)
    {
        // 1. Jalankan validasi
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
        ]);

        // 2. Jika ada file gambar, simpan dan dapatkan path-nya
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('flowers', 'public');
            $validatedData['image'] = $path;
        }

        // 3. Buat data baru di database
        Flower::create($validatedData);

        return redirect()->route('catalog')->with('success', 'Bunga berhasil ditambahkan!');
    }

    public function edit(Flower $flower)
    {
        return view('flowers.edit', compact('flower'));
    }

    public function update(Request $request, Flower $flower)
    {
        // 1. Jalankan validasi
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
        ]);

        // 2. Proses upload gambar baru (jika ada)
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($flower->image) {
                Storage::disk('public')->delete($flower->image);
            }
            // Simpan gambar baru dan tambahkan path ke data yang akan diupdate
            $validatedData['image'] = $request->file('image')->store('flowers', 'public');
        }

        // 3. Update data di database dengan semua data yang sudah divalidasi
        $flower->update($validatedData);

        return redirect()->route('catalog')->with('success', 'Data bunga berhasil diperbarui!');
    }

    public function destroy(Flower $flower)
    {
        // Hapus gambar dari storage jika ada
        if ($flower->image) {
            Storage::disk('public')->delete($flower->image);
        }

        $flower->delete();

        return redirect()->route('catalog')->with('success', 'Bunga berhasil dihapus!');
    }
}
