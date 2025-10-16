<?php

namespace App\Http\Controllers;

use App\Models\Bouquet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BouquetController extends Controller
{
    public function create()
    {
        return view('bouquet.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            // Langsung tambahkan path gambar ke data yang akan disimpan
            $validatedData['image'] = $request->file('image')->store('bouquets', 'public');
        }

        Bouquet::create($validatedData);

        return redirect()->route('catalog')->with('success', 'Bouquet berhasil ditambahkan!');
    }

    public function edit(Bouquet $bouquet)
    {
        return view('bouquet.edit', compact('bouquet'));
    }

    public function update(Request $request, Bouquet $bouquet)
    {
        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($bouquet->image) {
                Storage::disk('public')->delete($bouquet->image);
            }
            // Simpan gambar baru dan tambahkan path ke data yang akan diupdate
            $validatedData['image'] = $request->file('image')->store('bouquets', 'public');
        }

        // Update semua data sekaligus dengan data yang sudah tervalidasi
        $bouquet->update($validatedData);

        return redirect()->route('catalog')->with('success', 'Data bouquet berhasil diperbarui!');
    }

    public function destroy(Bouquet $bouquet) // DIGANTI: $Boquets menjadi $bouquet agar konsisten
    {
        if ($bouquet->image) {
            Storage::disk('public')->delete($bouquet->image);
        }

        $bouquet->delete();

        return redirect()->route('catalog')->with('success', 'Bouquet berhasil dihapus!');
    }
}
