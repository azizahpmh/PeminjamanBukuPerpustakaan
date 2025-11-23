@extends('layouts.app')

@section('title','Kelola Buku')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-6xl mx-auto">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-[var(--primary-dark)]">Kelola Buku</h1>
            <p class="text-xs text-gray-600">Tambah, ubah stok, dan hapus data buku.</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="btn-primary text-sm">
            + Tambah Buku
        </a>
    </div>

    @if(session('success'))
        <p class="text-sm text-green-600 mb-3">{{ session('success') }}</p>
    @endif

    <div class="card overflow-x-auto">
        <table class="w-full text-xs md:text-sm">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2 pr-2">Judul</th>
                    <th class="py-2 pr-2">Penulis</th>
                    <th class="py-2 pr-2 text-center">Stok</th>
                    <th class="py-2 pr-2 text-center">Dipinjam</th>
                    <th class="py-2 pr-2">Rating</th>
                    <th class="py-2 pr-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr class="border-b align-top">
                        <td class="py-2 pr-2">
                            <div class="flex items-center gap-2">
                                @if($book->cover_path)
                                    <img src="{{ asset('storage/'.$book->cover_path) }}"
                                         class="w-10 h-14 object-cover rounded">
                                @endif
                                <div>
                                    <div class="font-semibold">{{ $book->title }}</div>
                                    <div class="text-[11px] text-gray-500">
                                        @foreach($book->genres ?? [] as $g)
                                            <span class="inline-block bg-[var(--bg-secondary)] px-2 py-0.5 rounded-full mr-1 mb-1">
                                                {{ $g }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-2 pr-2">
                            <span class="text-xs text-gray-700">{{ $book->author }}</span>
                            <div class="text-[11px] text-gray-500">
                                {{ optional($book->published_at)->format('Y') }}
                            </div>
                        </td>
                        <td class="py-2 pr-2 text-center">
                            {{ $book->quantity }}
                        </td>
                        <td class="py-2 pr-2 text-center">
                            {{ $book->borrow_count }}
                        </td>
                        <td class="py-2 pr-2">
                            ⭐ {{ number_format($book->avg_rating,1) }}<br>
                            <span class="text-[11px] text-gray-500">
                                {{ $book->rating_count }} review
                            </span>
                        </td>
                        <td class="py-2 pr-0 text-right">
                            <div class="flex flex-col gap-1 items-end">
                                <a href="{{ route('admin.books.edit',$book) }}"
                                   class="text-xs text-[var(--primary)] underline">
                                    Edit Detail Buku
                                </a>

                                <form method="POST" action="{{ route('admin.books.destroy',$book) }}"
                                      onsubmit="return confirm('Yakin hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs text-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-xs text-gray-500">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $books->links() }}
        </div>
    </div>
</div>
@endsection
