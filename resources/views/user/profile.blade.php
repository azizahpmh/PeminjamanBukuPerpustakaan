@extends('layouts.app')

@section('title','Profil Saya')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-5xl mx-auto grid md:grid-cols-2 gap-6">

    {{-- ========================= --}}
    {{--      CARD PROFIL USER     --}}
    {{-- ========================= --}}
    <div class="profile-card" style="padding-bottom: 20px;">
        <h1 class="text-xl font-bold text-[var(--primary-dark)] mb-4">Profil Pengguna</h1>

        {{-- Notifikasi sukses --}}
        @if(session('profile_success'))
            <p class="text-xs text-green-600 mb-2">{{ session('profile_success') }}</p>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 text-sm">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="text-sm font-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name',$user->name) }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email',$user->email) }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Telepon & NIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold">No. HP</label>
                    <input type="text" name="phone" value="{{ old('phone',$user->phone) }}"
                           class="w-full border rounded px-3 py-2 text-sm @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold">NIK</label>
                    <input type="text" name="identity_number" value="{{ old('identity_number',$user->identity_number) }}"
                           class="w-full border rounded px-3 py-2 text-sm @error('identity_number') border-red-500 @enderror">
                    @error('identity_number')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-gray-500 mt-1">NIK harus 16 digit dan unik.</p>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="pt-2">
                <button class="btn-primary w-full text-sm py-2.5">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>

    {{-- ========================= --}}
    {{--     CARD RINGKASAN / PASSWORD --}}
    {{-- ========================= --}}
    <div class="profile-card" style="padding-bottom: 20px;">

        {{-- Ringkasan --}}
        <div class="mb-5">
            <h2 class="text-lg font-bold text-[var(--primary-dark)] mb-3">Ringkasan Peminjaman</h2>

            <p class="text-sm mb-1">
                Total Peminjaman:
                <span class="font-semibold">{{ $totalLoans }}</span>
            </p>

            <p class="text-sm mb-3">
                Peminjaman Aktif:
                <span class="font-semibold">{{ $activeLoans }}</span>
            </p>

            <div class="space-y-2 text-sm">
                <a href="{{ route('books.index') }}" class="btn-primary w-full block text-center py-2.5">
                    Cari Buku
                </a>
                <a href="{{ route('loans.user') }}" class="btn-primary w-full block text-center py-2.5">
                    Riwayat Peminjaman
                </a>
            </div>
        </div>

        <hr class="my-4">

        {{-- Ubah password --}}
        <div>
            <h2 class="text-lg font-bold text-[var(--primary-dark)] mb-3">Ubah Password</h2>

            @if(session('password_success'))
                <p class="text-xs text-green-600 mb-2">{{ session('password_success') }}</p>
            @endif

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-3 text-sm">
                @csrf
                @method('PUT')

                <div>
                    <label class="text-sm font-semibold">Password Lama</label>
                    <input type="password" name="current_password"
                           class="w-full border rounded px-3 py-2 @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold">Password Baru</label>
                    <input type="password" name="password"
                           class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border rounded px-3 py-2">
                </div>

                <button class="btn-primary w-full py-2.5">
                    Ubah Password
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
