<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::latest()->get();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:255|unique:bukus,isbn',
            'tahun_terbit' => 'nullable|integer|min:1901|max:2155',
            'pengarang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
        ]);

        Buku::create($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Buku $buku)
    {
        return view('buku.form', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isbn' => ['nullable', 'string', 'max:255', Rule::unique('bukus', 'isbn')->ignore($buku->id)],
            'tahun_terbit' => 'nullable|integer|min:1901|max:2155',
            'pengarang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
        ]);

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
