<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('assets/gambar/kategori');
            $image->move($destinationPath, $name);
            $data['gambar_kategori'] = $name;
        }

        if ($request->id_kategori) {
            $kategori = Kategori::find($request->id_kategori);
            $kategori->update($data);
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate');
        } else {
            Kategori::create($data);
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
        }
    }

    public function edit($id)
    {
        $kategori = Kategori::find($id);
        return view('admin.kategori.form', compact('kategori'));
    }

    public function delete($id)
    {
        Kategori::find($id)->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
    }
}
