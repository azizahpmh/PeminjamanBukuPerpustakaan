@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-[var(--primary-dark)] mb-4">
        Dashboard Admin
    </h1>

    @if(session('success'))
        <p class="text-sm text-green-600 mb-3">{{ session('success') }}</p>
    @endif

    <div class="grid md:grid-cols-3 gap-4 mb-8">
        <div class="card">
            <p class="text-xs text-gray-500 mb-1">Total Buku</p>
            <p class="text-2xl font-bold text-[var(--primary-dark)]">
                {{ $totalBooks ?? '-' }}
            </p>
        </div>
        <div class="card">
            <p class="text-xs text-gray-500 mb-1">Total Peminjaman</p>
            <p class="text-2xl font-bold text-[var(--primary-dark)]">
                {{ $totalLoans ?? '-' }}
            </p>
        </div>
        <div class="card">
            <p class="text-xs text-gray-500 mb-1">Peminjaman Aktif</p>
            <p class="text-2xl font-bold text-[var(--primary-dark)]">
                {{ $activeLoans ?? '-' }}
            </p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="card">
            <h2 class="text-lg font-bold text-[var(--primary-dark)] mb-3">
                Aksi Cepat
            </h2>
            <div class="space-y-2 text-sm">
                <a href="{{ route('admin.books.create') }}" class="btn-primary w-full text-center block">
                    + Tambah Buku Baru
                </a>
                <a href="{{ route('admin.books.index') }}" class="btn-primary w-full text-center block">
                    Kelola Buku
                </a>
                <a href="{{ route('admin.loans.index') }}" class="btn-primary w-full text-center block">
                    Kelola Peminjaman
                </a>
            </div>
        </div>

        <div class="card">
            <h2 class="text-lg font-bold text-[var(--primary-dark)] mb-3">
                Info Singkat
            </h2>
            <p class="text-sm text-gray-700 leading-relaxed">
                Gunakan dashboard ini untuk memantau aktivitas perpustakaan:
                jumlah buku, riwayat peminjaman, dan peminjaman yang masih aktif.
                Admin dapat menambah, mengubah, dan menghapus data buku, serta
                memverifikasi status peminjaman (diajukan, dipinjam, dikembalikan).
            </p>
        </div>
    </div>
</div>
@endsection
