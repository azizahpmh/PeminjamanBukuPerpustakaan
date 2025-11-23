@extends('layouts.app')
@section('title',$book->title)

@section('content')
<div class="px-6 md:px-10 py-8 grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">
    <div class="md:col-span-2 card">
        <div class="flex gap-4">
            @if($book->cover_path)
                <img src="{{ asset('storage/'.$book->cover_path) }}"
                     alt="Cover {{ $book->title }}"
                     class="w-32 h-44 object-cover rounded-lg shadow">
            @endif

            <div class="flex-1">
                <h1 class="text-2xl font-bold mb-1">{{ $book->title }}</h1>
                <p class="text-sm text-gray-600 mb-2">oleh {{ $book->author }}</p>
                <p class="text-xs mb-1">
                    Tahun terbit:
                    {{ optional($book->published_at)->format('Y') ?? '-' }}
                </p>
                <p class="text-xs mb-1">
                    Genre:
                    @forelse($book->genres ?? [] as $g)
                        <span class="inline-block text-[11px] bg-[var(--bg-secondary)] px-2 py-0.5 rounded-full mr-1 mb-1">
                            {{ $g }}
                        </span>
                    @empty
                        <span class="text-[11px] text-gray-500">Tidak ada data genre.</span>
                    @endforelse
                </p>
                <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                    <span class="flex items-center gap-2">
                        <span class="text-yellow-400 text-2xl">&#9733;</span>
                        <span class="text-base">{{ number_format($book->avg_rating,1) }}</span>
                        <span class="text-xs text-gray-500">({{ $book->rating_count }} review)</span>
                    </span>
                    <span>Stok: {{ $book->quantity }}</span>
                    <span>Dipinjam: {{ $book->borrow_count }} kali</span>
                </div>
            </div>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-gray-800">
            {{ $book->synopsis ?? 'Belum ada sinopsis untuk buku ini.' }}
        </p>

        <form method="POST" action="{{ route('cart.add',$book) }}" class="mt-4">
            @csrf
            <button class="btn-primary"
                    @if($book->quantity==0) disabled class="btn-primary opacity-50 cursor-not-allowed" @endif>
                Tambahkan ke Keranjang
            </button>
        </form>
    </div>

    {{-- Modern review card --}}
    <div class="card">
        <h3 class="font-semibold mb-2 text-[var(--primary-dark)]">Beri Rating & Review</h3>

        @if(session('error'))
            <p class="text-xs text-red-600 mb-2">{{ session('error') }}</p>
        @endif
        @if(session('success'))
            <p class="text-xs text-green-600 mb-2">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('reviews.store',$book) }}" class="space-y-3 text-sm">
            @csrf

            <div>
                <label class="text-sm font-semibold block mb-1">Rating</label>
                <div class="flex items-center gap-2">
                    <div class="flex gap-1 text-3xl cursor-pointer" id="star-rating">
                        @for($i=1; $i<=5; $i++)
                            <span data-value="{{ $i }}" class="star text-gray-300">&#9733;</span>
                        @endfor
                    </div>
                    <span id="rating-label" class="text-xs text-gray-600">Sangat bagus</span>
                </div>
                <input type="hidden" name="rating" id="rating-input" value="5">
                @error('rating')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold">Review</label>
                <textarea name="comment" rows="3"
                          class="w-full border rounded px-3 py-2 text-sm @error('comment') border-red-500 @enderror"
                          placeholder="Ceritakan pengalamanmu membaca buku ini...">{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button class="btn-primary w-full text-sm">Kirim Review</button>
        </form>
    </div>
</div>

<div class="px-6 md:px-10 pb-10 max-w-6xl mx-auto">
    <div class="card">
        <h3 class="font-semibold mb-3 text-[var(--primary-dark)]">Review Pembaca</h3>
        @forelse($reviews as $review)
            <div class="border-b py-2 text-sm">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-sm">{{ $review->user->name }}</span>
                    <span class="text-yellow-500 text-lg">
                        @for($i=1; $i<=5; $i++)
                            @if($i <= $review->rating)
                                &#9733;
                            @else
                                <span class="text-gray-300">&#9733;</span>
                            @endif
                        @endfor
                    </span>
                </div>
                <p class="text-xs text-gray-700 mt-1">{{ $review->comment }}</p>
            </div>
        @empty
            <p class="text-xs text-gray-500">Belum ada review.</p>
        @endforelse
    </div>
</div>

@section('modals')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('#star-rating .star');
        const input = document.getElementById('rating-input');
        const label = document.getElementById('rating-label');

        const labels = {
            1: 'Sangat buruk',
            2: 'Buruk',
            3: 'Biasa saja',
            4: 'Bagus',
            5: 'Sangat bagus',
        };

        function setStars(value) {
            stars.forEach(star => {
                const v = parseInt(star.getAttribute('data-value'));
                if (v <= value) {
                    star.classList.add('text-yellow-400');
                    star.classList.remove('text-gray-300');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
            if (label) {
                label.textContent = labels[value] || '';
            }
        }

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const value = parseInt(this.getAttribute('data-value'));
                input.value = value;
                setStars(value);
            });
        });

        setStars(parseInt(input.value));
    });
</script>
@endsection
@endsection
