@extends('layouts.app')

@section('title','Tambah Buku')

@section('content')
<div class="px-6 md:px-10 py-8 flex justify-center">
    <div class="card w-full max-w-2xl">
        <h1 class="text-2xl font-bold text-[var(--primary-dark)] mb-4 text-center">
            Tambah Buku Baru
        </h1>

        @if($errors->any())
            <div class="mb-4 text-red-600 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-semibold">Judul Buku</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('title') border-red-500 @enderror" required>
                @error('title')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Penulis</label>
                <input type="text" name="author" value="{{ old('author') }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('author') border-red-500 @enderror" required>
                @error('author')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Tahun Terbit</label>
                <input type="date" name="published_at" value="{{ old('published_at') }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('published_at') border-red-500 @enderror">
                @error('published_at')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Sinopsis</label>
                <textarea name="synopsis" rows="3"
                          class="w-full border rounded px-3 py-2 text-sm @error('synopsis') border-red-500 @enderror"
                          placeholder="Tulis sinopsis singkat buku...">{{ old('synopsis') }}</textarea>
                @error('synopsis')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold block">Cover Buku</label>
                <div class="flex items-center gap-3 mt-2">
                    <input type="file" name="cover" id="cover"
                           accept="image/*"
                           class="file-input-hidden @error('cover') border-red-500 @enderror">
                    <label for="cover" class="file-input-label">
                        Pilih Cover
                    </label>
                    <span id="cover-name" class="text-xs text-gray-600">
                        Belum ada file dipilih
                    </span>
                </div>
                @error('cover')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Stok Buku</label>
                <input type="number" name="quantity" min="0" value="{{ old('quantity',0) }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('quantity') border-red-500 @enderror" required>
                @error('quantity')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Genre (bisa pilih banyak)</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-3 gap-y-2 mt-2">
                    @foreach($genres as $g)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox"
                                   name="genres[]"
                                   value="{{ $g }}"
                                   @if(is_array(old('genres')) && in_array($g, old('genres'))) checked @endif
                                   class="rounded border-gray-300">
                            <span>{{ ucfirst($g) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('genres')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button class="btn-primary w-full text-sm">Simpan Buku</button>
            </div>
        </form>
    </div>
</div>

@section('modals')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const coverInput = document.getElementById('cover');
        const coverName = document.getElementById('cover-name');
        if (coverInput && coverName) {
            coverInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    coverName.textContent = this.files[0].name;
                } else {
                    coverName.textContent = 'Belum ada file dipilih';
                }
            });
        }
    });
</script>
@endsection
@endsection
