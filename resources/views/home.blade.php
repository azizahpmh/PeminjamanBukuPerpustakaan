@extends('layouts.app')

@section('title','Beranda')

@section('content')
<div class="hero px-6 md:px-10 py-10 md:py-14">
    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8 items-center">
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-[var(--primary-dark)] mb-3">
                Selamat datang di Librarium
            </h1>
            <p class="text-sm md:text-base text-gray-700 mb-4 leading-relaxed">
                Kelola peminjaman buku dengan mudah, cepat, dan terorganisir.
                Temukan koleksi favoritmu, ajukan peminjaman, dan dapatkan rekomendasi
                berdasarkan buku yang sering kamu baca.
            </p>
            <div class="flex flex-wrap gap-3 mt-4">
                <a href="{{ route('books.index') }}" class="btn-primary text-sm">
                    Jelajahi Koleksi Buku
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.loans.index') }}" class="btn-primary text-sm bg-[var(--bg-secondary)] text-[var(--primary-dark)] hover:bg-[var(--primary-dark)] hover:text-white">
                        Kelola Peminjaman
                    </a>
                @else
                    <a href="{{ route('loans.user') }}" class="btn-primary text-sm bg-[var(--bg-secondary)] text-[var(--primary-dark)] hover:bg-[var(--primary-dark)] hover:text-white">
                        Lihat Riwayat Peminjaman
                    </a>
                @endif
            </div>
        </div>
        <div class="hidden md:block">
            <div class="w-full h-56"></div>
        </div>
    </div>
</div>

<div class="px-6 md:px-10 py-8 space-y-8 max-w-6xl mx-auto">

    {{-- Pengingat peminjaman --}}
    @if($reminders->count() > 0)
        <div class="card border-l-4 border-[var(--primary)]">
            <h3 class="text-sm font-bold text-[var(--primary-dark)] mb-2">
                Pengingat Peminjaman
            </h3>
            <ul class="text-xs text-gray-700 list-disc pl-5 space-y-1">
                @foreach($reminders as $loan)
                    @php
                        $daysLeft = now()->diffInDays($loan->due_date, false);
                    @endphp
                    <li>
                        ID {{ $loan->loan_code }} -
                        Jatuh tempo: {{ $loan->due_date->format('d M Y') }}
                        @if($daysLeft < 0)
                            (<span class="text-red-600">Terlambat {{ abs($daysLeft) }} hari</span>)
                        @elseif($daysLeft == 0)
                            (<span class="text-red-600">Jatuh tempo hari ini</span>)
                        @else
                            (<span class="text-orange-600">Sisa {{ $daysLeft }} hari</span>)
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Top 10 Buku --}}
    <section>
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-xl font-bold text-[var(--primary-dark)]">Top 10 Buku</h2>
            <a href="{{ route('books.index') }}" class="text-xs text-[var(--primary)] underline">
                Lihat semua
            </a>
        </div>

        <div class="grid md:grid-cols-5 gap-4">
            @forelse($topBooks as $book)
                <div class="card p-3 flex flex-col">
                    @if($book->cover_path)
                        <img src="{{ asset('storage/'.$book->cover_path) }}"
                             alt="Cover {{ $book->title }}"
                             class="w-full h-40 object-cover rounded-lg mb-2">
                    @endif
                    <h3 class="font-semibold text-sm mb-1 line-clamp-2">{{ $book->title }}</h3>
                    <p class="text-xs text-gray-600 mb-1">{{ $book->author }}</p>
                    <p class="text-[11px] mb-1">
                        ⭐ {{ number_format($book->avg_rating,1) }} ({{ $book->rating_count }} review)
                    </p>
                    <p class="text-[11px] text-gray-600 mb-2">
                        Stok: {{ $book->quantity }}
                    </p>
                    <a href="{{ route('books.show',$book) }}"
                       class="btn-primary w-full text-xs mt-auto text-center">
                        Lihat Detail
                    </a>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada buku.</p>
            @endforelse
        </div>
    </section>

    {{-- Rekomendasi Buku --}}
    <section>
        <h2 class="text-xl font-bold text-[var(--primary-dark)] mb-3">Rekomendasi Untuk Anda</h2>

        @if(empty($recommendations) || count($recommendations) === 0)
            <p class="text-xs text-gray-600">
                Belum ada rekomendasi. Cobalah meminjam beberapa buku dulu, sistem akan
                belajar dari genre yang sering Anda pinjam.
            </p>
        @else
            <div class="grid md:grid-cols-5 gap-4">
                @foreach($recommendations as $book)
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
                                <span class="inline-block bg-[var(--bg-secondary)] px-2 py-0.5 rounded-full text-[10px] mr-1 mb-1">
                                    {{ $g }}
                                </span>
                            @endforeach
                        </p>
                        <p class="text-[11px] text-gray-600 mb-2">
                            Stok: {{ $book->quantity }}
                        </p>
                        <a href="{{ route('books.show',$book) }}"
                           class="btn-primary w-full text-xs mt-auto text-center">
                            Lihat Detail
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
