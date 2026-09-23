<?php

namespace App\Http\Controllers;

use App\Models\Food; //Menghubungkan model food
use Illuminate\Http\Request; //Menghubungkan request untuk menangani data form
use Illuminate\Support\Facades\Storage; //Import Storage untuk mengelola penyimpanan file/gambar

class FoodController extends Controller
{
    // Menampilkan daftar makanan di halaman admin
    public function index()
    {
        // Mengambil data makanan terbaru dan menampilkannya dengan pagination
        $foods = Food::latest()->paginate(10);
        return view('admin.foods.index', compact('foods'));
    }

    // Menampilkan form untuk menambahkan makanan baru
    public function create()
    {
        return view('admin.foods.create');
    }

    // Menyimpan data makanan baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:Makanan,Minuman,Cemilan',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Ini untuk menyimpan path gambar
        $imagePath = null;

        // Cek apa ada file gambar di up
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('foods', 'public');
        }

        // Nyimpan data makanan ke db
        Food::create([
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        // balik ke halaman daftar makanan dengan pesan sukses
        return redirect()->route('foods.index')->with('success', 'Data makanan berhasil ditambahkan!');
    } 

    // Menampilkan form untuk mengedit makanan
    public function edit(Food $food)
    {
        return view('admin.foods.edit', compact('food'));
    }


    // update data makanan
    public function update(Request $request, Food $food)
    {
        //validasi input
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:Makanan,Minuman,Cemilan',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Diubah ke nullable dan mimes
        ]);

        //path gambar lama sebagai default
        $imagePath = $food->image;

        // jika ada file gambar baru, hapus gambar lama dan simpan yang baru
        if ($request->hasFile('image')) {
            if ($food->image && Storage::disk('public')->exists($food->image)) {
                Storage::disk('public')->delete($food->image);
            }
            $imagePath = $request->file('image')->store('foods', 'public');
        }

        //memperbarui data makanan di db
        $food->update([
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect()->route('foods.index')->with('success', 'Data makanan berhasil diperbarui!');
    }
    
    // Menghapus data makanan
    public function destroy(Food $food)
    {
        // cek apakah ada gambar yang terkait dengan makanan ini, jika ada hapus dari storage
        if ($food->image && Storage::disk('public')->exists($food->image)) {
            Storage::disk('public')->delete($food->image);
        }
        $food->delete();

        return redirect()->route('foods.index')->with('success', 'Data makanan berhasil dihapus!');
    }
}