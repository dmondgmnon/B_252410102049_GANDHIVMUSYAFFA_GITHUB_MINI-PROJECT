<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Category;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    public function index()
    {
        $bahan = Bahan::with('category')->latest()->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('pengelolaan', compact('bahan', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
        ]);

        Bahan::create($data);

        return redirect()->route('pengelolaan')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function update(Request $request, Bahan $bahan)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
        ]);

        $bahan->update($data);

        return redirect()->route('pengelolaan')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(Bahan $bahan)
    {
        $bahan->delete();

        return redirect()->route('pengelolaan')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
