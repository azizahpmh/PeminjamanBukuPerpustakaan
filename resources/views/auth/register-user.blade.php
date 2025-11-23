@extends('layouts.app')

@section('title','Daftar User')

@section('content')
<div class="flex items-center justify-center py-10 px-4">
    <div class="card w-full max-w-2xl">
        {{-- Toggle User/Admin besar di tengah --}}
        <div class="flex justify-center mb-4">
            <div class="inline-flex bg-[var(--bg-secondary)] rounded-full p-1">
                <a href="{{ route('register.user') }}"
                   class="px-5 py-1.5 rounded-full text-xs md:text-sm font-semibold bg-white text-[var(--primary-dark)]">
                    User
                </a>
                <a href="{{ route('register.admin') }}"
                   class="px-5 py-1.5 rounded-full text-xs md:text-sm font-semibold text-[var(--primary-dark)] hover:bg-white">
                    Admin
                </a>
            </div>
        </div>

        <h2 class="text-2xl font-bold mb-4 text-[var(--primary-dark)] text-center">
            Daftar sebagai User
        </h2>

        <!-- @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm">
                {{ $errors->first() }}
            </div>
        @endif -->

        <form method="POST" action="{{ url('/register/user') }}" enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div>
                <label class="text-sm font-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border rounded px-3 py-2 text-sm @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border rounded px-3 py-2 text-sm @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">NIK (16 digit)</label>
                <input type="text" name="identity_number" value="{{ old('identity_number') }}" required
                       class="w-full border rounded px-3 py-2 text-sm @error('identity_number') border-red-500 @enderror">
                @error('identity_number')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       class="w-full border rounded px-3 py-2 text-sm @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Password</label>
                <input type="password" name="password" required
                       class="w-full border rounded px-3 py-2 text-sm @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border rounded px-3 py-2 text-sm">
            </div>

            <div class="md:col-span-2">
                <label class="text-sm font-semibold block">
                    Upload Kartu Identitas
                    <span class="block text-xs text-gray-500">
                        KTP/KTM/kartu identitas lain (gambar, maks 2MB).
                    </span>
                </label>
                <div class="flex items-center gap-4 mt-2">
                    <input type="file" name="identity_card" id="identity_card_user"
                           accept="image/*"
                           class="file-input-hidden @error('identity_card') border-red-500 @enderror">
                    <label for="identity_card_user" class="file-input-label">
                        Pilih File
                    </label>
                    <span id="identity-card-user-name" class="text-xs text-gray-600">
                        Belum ada file dipilih
                    </span>
                </div>
                @error('identity_card')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2 mt-2">
                <button class="btn-primary w-full">Daftar sebagai User</button>
            </div>

            <div class="md:col-span-2 mt-3 text-center text-sm">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[var(--primary)] font-semibold underline">
                    Masuk di sini
                </a>
            </div>
        </form>
    </div>
</div>

@section('modals')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('identity_card_user');
        const fileNameSpan = document.getElementById('identity-card-user-name');
        if (fileInput && fileNameSpan) {
            fileInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    fileNameSpan.textContent = this.files[0].name;
                } else {
                    fileNameSpan.textContent = 'Belum ada file dipilih';
                }
            });
        }
    });
</script>
@endsection
@endsection
