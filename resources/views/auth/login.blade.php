@extends('layouts.app')

@section('title','Masuk')

@section('content')
<div class="flex items-center justify-center py-16 px-4">
    <div class="card w-full max-w-md">
        <h2 class="text-2xl font-bold mb-4 text-center text-[var(--primary-dark)]">
            Masuk ke Librarium
        </h2>

        @if (session('status'))
            <div class="mb-4 text-green-600 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email" required
                       value="{{ old('email') }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('email') border-red-500 @enderror">
                @error('email')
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
            <button class="btn-primary w-full mt-2">Masuk</button>
        </form>

        <div class="mt-5 text-center text-sm">
            Belum punya akun?
                <a href="{{ route('register') }}" class="text-[var(--primary)] font-semibold underline">
                    Daftar di sini
                </a>
        </div>
    </div>
</div>
@endsection
