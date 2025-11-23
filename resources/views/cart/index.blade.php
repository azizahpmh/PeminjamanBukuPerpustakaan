@extends('layouts.app')

@section('title','Keranjang Buku')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-5xl mx-auto">

    <h1 class="text-2xl font-bold text-[var(--primary-dark)] mb-4">Keranjang Buku</h1>

    @if(session('success'))
        <p class="text-sm text-green-600 mb-3">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p class="text-sm text-red-600 mb-3">{{ session('error') }}</p>
    @endif

    @if($items->isEmpty())
        <div class="card text-center text-sm text-gray-600">
            Keranjang Anda masih kosong.
        </div>
        @else
        <div class="grid gap-4">
            @foreach($items as $item)
                <div class="card flex items-center gap-4">
                    @if($item->book->cover_path)
                        <img src="{{ asset('storage/'.$item->book->cover_path) }}"
                             class="w-20 h-28 object-cover rounded">
                    @endif

                    <div class="flex-1">
                        <h3 class="font-semibold text-sm">{{ $item->book->title }}</h3>
                        <p class="text-xs text-gray-600">oleh {{ $item->book->author }}</p>
                        <p class="text-xs mt-1">Jumlah: {{ $item->quantity }}</p>
                    </div>

                    <form method="POST" action="{{ route('cart.remove',$item->id) }}">
                        @csrf
                        <button class="text-red-600 text-xs font-semibold">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>

        <form class="mt-6" method="POST" action="{{ route('loans.submit') }}">
            @csrf
            <button class="btn-primary w-full text-sm py-3">
                Ajukan Peminjaman
            </button>
        </form>
    @endif
</div>
@endsection
