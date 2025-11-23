@extends('layouts.app')

@section('title','Daftar Buku')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[var(--primary-dark)]">Cari & Lihat Buku</h1>
            <p class="text-xs text-gray-600">Temukan buku yang ingin Anda pinjam di Librarium.</p>
        </div>

        <form action="{{ route('books.search') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="q" value="{{ $q ?? '' }}"
                   placeholder="Cari judul atau penulis..."
                   class="border rounded-full px-4 py-2 text-sm w-full md:w-64">
            <button class="btn-primary text-sm">Cari</button>
        </form>
    </div>

    @if(isset($q))
        <p class="text-xs mb-3">Hasil pencarian untuk: <strong>{{ $q }}</strong></p>
    @endif

    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($books as $book)
            <div class="card p-3 flex flex-col">
                @if($book->cover_path)
                    <img src="{{ asset('storage/'.$book->cover_path) }}"
                         alt="Cover {{ $book->title }}"
                         class="w-full h-40 object-cover rounded-lg mb-2">
                @endif

                <h3 class="font-semibold text-sm mb-1 line-clamp-2">{{ $book->title }}</h3>
                <p class="text-xs text-gray-600 mb-1">{{ $book->author }}</p>

                <p class="text-[11px] mb-1">
                    @foreach($book->genres ?? [] as $g)
                        <span class="inline-block bg-[var(--bg-secondary)] px-2 py-0.5 rounded-full mr-1 mb-1">
                            {{ $g }}
                        </span>
                    @endforeach
                </p>

                <p class="text-[11px] mb-2">
                    ⭐ {{ number_format($book->avg_rating,1) }} ({{ $book->rating_count }} review)
                </p>

                <a href="{{ route('books.show',$book) }}"
                   class="btn-primary text-xs w-full mt-auto text-center">
                    Lihat Detail
                </a>
            </div>
        @empty
            <p class="text-sm text-gray-500 col-span-4">Belum ada buku.</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $books->links() }}
    </div>
</div>
@endsection
