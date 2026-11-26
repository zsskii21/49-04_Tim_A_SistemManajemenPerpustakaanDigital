@extends('layouts.bootstrap')

@section('title', isset($buku) ? 'Edit Buku' : 'Tambah Buku')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">
            <h2 class="mb-4">{{ isset($buku) ? 'Edit Buku' : 'Tambah Buku' }}</h2>

            <form action="{{ isset($buku) ? route('buku.update', $buku->id) : route('buku.store') }}" method="POST">
                @csrf
                @if(isset($buku))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul ?? '') }}" required>
                    @error('judul') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $buku->isbn ?? '') }}">
                    @error('isbn') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" min="1901" max="2155" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}">
                    @error('tahun_terbit') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang', $buku->pengarang ?? '') }}" required>
                    @error('pengarang') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $buku->kategori ?? '') }}" required>
                    @error('kategori') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
