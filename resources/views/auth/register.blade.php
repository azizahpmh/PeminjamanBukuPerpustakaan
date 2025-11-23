@extends('layouts.app')

@section('title','Register')

@section('content')
<div class="flex items-center justify-center py-10 px-4">
    <div class="card w-full max-w-2xl">
        <h2 class="text-2xl font-bold mb-4 text-[var(--primary-dark)] text-center">
            Daftar Akun Librarium
        </h2>

        @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/register') }}" enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            {{-- Role toggle --}}
            <div class="md:col-span-2">
                <label class="text-sm font-semibold block mb-2">Daftar sebagai</label>
                <div class="inline-flex rounded-full bg-[var(--bg-secondary)] p-1 text-xs">
                    @php
                        $roleOld = old('role','user');
                    @endphp
                    <button type="button"
                            data-role="user"
                            class="role-toggle px-4 py-1 rounded-full font-semibold
                                {{ $roleOld === 'user' ? 'bg-[var(--primary)] text-white' : 'text-[var(--primary-dark)]' }}">
                        User
                    </button>
                    <button type="button"
                            data-role="admin"
                            class="role-toggle px-4 py-1 rounded-full font-semibold
                                {{ $roleOld === 'admin' ? 'bg-[var(--primary)] text-white' : 'text-[var(--primary-dark)]' }}">
                        Admin
                    </button>
                </div>
                <input type="hidden" name="role" id="role-input" value="{{ $roleOld }}">
                @error('role')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-gray-500 mt-1">
                    User: peminjam buku. Admin: pengelola perpustakaan.
                </p>
            </div>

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

            {{-- NIK hanya untuk user --}}
            <div id="nik-wrapper">
                <label class="text-sm font-semibold">NIK</label>
                <input type="text" name="identity_number" value="{{ old('identity_number') }}"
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
                        User: KTP/KTM/kartu lain. Admin: Kartu Tanda Pegawai.
                    </span>
                </label>
                <div class="flex items-center gap-3 mt-2">
                    <input type="file" name="identity_card" id="identity_card"
                           accept="image/*"
                           class="file-input-hidden @error('identity_card') border-red-500 @enderror">
                    <label for="identity_card" class="file-input-label">
                        Pilih File
                    </label>
                    <span id="identity-card-name" class="text-xs text-gray-600">
                        Belum ada file dipilih
                    </span>
                </div>
                @error('identity_card')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2 mt-2">
                <button class="btn-primary w-full">Daftar</button>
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
        const roleInput = document.getElementById('role-input');
        const roleButtons = document.querySelectorAll('.role-toggle');
        const nikWrapper = document.getElementById('nik-wrapper');
        const nikInput = nikWrapper ? nikWrapper.querySelector('input[name="identity_number"]') : null;

        function applyRoleUI(role) {
            if (!nikWrapper || !nikInput) return;
            if (role === 'user') {
                nikWrapper.classList.remove('hidden');
                nikInput.disabled = false;
            } else {
                nikWrapper.classList.add('hidden');
                nikInput.disabled = true;
                nikInput.value = '';
            }
        }

        roleButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const role = this.getAttribute('data-role');
                roleInput.value = role;

                roleButtons.forEach(b => {
                    b.classList.remove('bg-[var(--primary)]','text-white');
                    b.classList.add('text-[var(--primary-dark)]');
                });
                this.classList.add('bg-[var(--primary)]','text-white');
                this.classList.remove('text-[var(--primary-dark)]');

                applyRoleUI(role);
            });
        });

        applyRoleUI(roleInput.value || 'user');

        // File input label
        const fileInput = document.getElementById('identity_card');
        const fileNameSpan = document.getElementById('identity-card-name');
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
