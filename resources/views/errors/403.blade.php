@extends('layouts.bootstrap')

@section('title', 'Akses Ditolak')

@section('content')
<div class="container py-5 text-center">
    <h1 class="display-4">403</h1>
    <h4 class="mb-3">Akses Ditolak</h4>
    <p class="text-muted">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}
    </p>
    <a href="{{ route('buku.index') }}" class="btn btn-primary">Kembali ke Katalog Buku</a>
</div>
@endsection
