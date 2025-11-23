@extends('layouts.app')

@section('title','Profil Admin')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-5xl mx-auto grid md:grid-cols-2 gap-5">

    {{-- Profil Admin --}}
    <div class="profile-card">
        <h1 class="text-xl font-bold text-[var(--primary-dark)] mb-3">Profil Admin</h1>

        @if(session('profile_success'))
            <p class="text-xs text-green-600 mb-2">{{ session('profile_success') }}</p>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-3 text-sm">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name',$user->name) }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email',$user->email) }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-semibold">No. HP</label>
                    <input type="text" name="phone" value="{{ old('phone',$user->phone) }}"
                           class="w-full border rounded px-3 py-2 text-sm @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold">No. Pegawai</label>
                    <input type="text" name="identity_number" value="{{ old('identity_number',$user->identity_number) }}"
                           class="w-full border rounded px-3 py-2 text-sm @error('identity_number') border-red-500 @enderror">
                    @error('identity_number')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-1">
                <button class="btn-primary w-full text-sm">Simpan Profil</button>
            </div>
        </form>
    </div>

    {{-- Statistik & Ubah Password --}}
    <div class="profile-card flex flex-col gap-4">
        <div>
            <h2 class="text-lg font-bold text-[var(--primary-dark)] mb-2">Statistik Perpustakaan</h2>

            <p class="text-sm mb-1">
                Total Buku:
                <span class="font-semibold">{{ $totalBooks }}</span>
            </p>
            <p class="text-sm mb-1">
                Total Peminjaman:
                <span class="font-semibold">{{ $totalLoans }}</span>
            </p>
            <p class="text-sm mb-1">
                Peminjaman Aktif:
                <span class="font-semibold">{{ $activeLoans }}</span>
            </p>

            <div class="mt-3 space-y-2 text-sm">
                <a href="{{ route('admin.books.index') }}" class="btn-primary block text-center">
                    Kelola Buku
                </a>
                <a href="{{ route('admin.loans.index') }}" class="btn-primary block text-center">
                    Kelola Peminjaman
                </a>
            </div>
        </div>

        <div class="border-t pt-3">
            <h2 class="text-lg font-bold text-[var(--primary-dark)] mb-2">Ubah Password</h2>

            @if(session('password_success'))
                <p class="text-xs text-green-600 mb-2">{{ session('password_success') }}</p>
            @endif

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-2 text-sm">
                @csrf
                @method('PUT')

                <div>
                    <label class="text-sm font-semibold">Password Lama</label>
                    <input type="password" name="current_password"
                           class="w-full border rounded px-3 py-2 text-sm @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold">Password Baru</label>
                    <input type="password" name="password"
                           class="w-full border rounded px-3 py-2 text-sm @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border rounded px-3 py-2 text-sm">
                </div>

                <button class="btn-primary w-full text-sm">Ubah Password</button>
            </form>
        </div>
    </div>

</div>
@endsection
