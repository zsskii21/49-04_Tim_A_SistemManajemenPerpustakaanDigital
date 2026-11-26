@extends('layouts.bootstrap')

@section('title', 'Katalog Buku')

@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Katalog Buku</h2>
        @if($isAdmin)
            <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Judul</th>
                        <th>ISBN</th>
                        <th>Tahun</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        @if($isAdmin)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->isbn ?? '-' }}</td>
                            <td>{{ $item->tahun_terbit ?? '-' }}</td>
                            <td>{{ $item->pengarang }}</td>
                            <td>{{ $item->kategori }}</td>
                            @if($isAdmin)
                                <td>
                                    <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('buku.destroy', $item->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center py-4">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
