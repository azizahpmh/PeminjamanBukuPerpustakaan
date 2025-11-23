@extends('layouts.app')

@section('title','Riwayat Peminjaman')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-5xl mx-auto">

    <h1 class="text-2xl font-bold text-[var(--primary-dark)] mb-4">Riwayat Peminjaman</h1>

    @if($loans->isEmpty())
        <div class="card text-center text-sm text-gray-600">
            Belum ada riwayat peminjaman.
        </div>
    @else
        <div class="space-y-5">
            @foreach($loans as $loan)
                <div class="card">
                    <div class="flex justify-between mb-2">
                        <div>
                            <p class="text-sm font-semibold">ID: {{ $loan->loan_code }}</p>
                            <p class="text-xs text-gray-600">Status: {{ ucfirst($loan->status) }}</p>
                        </div>
                        <p class="text-xs">
                            {{ $loan->borrow_date->format('d M Y') }} -  
                            {{ $loan->due_date->format('d M Y') }}
                        </p>
                    </div>

                    <hr class="my-2">

                    @foreach($loan->items as $item)
                        <div class="flex items-center gap-4 py-2">
                            @if($item->book->cover_path)
                                <img src="{{ asset('storage/'.$item->book->cover_path) }}"
                                     class="w-14 h-20 object-cover rounded">
                            @endif

                            <div>
                                <p class="text-sm font-semibold">{{ $item->book->title }}</p>
                                <p class="text-xs text-gray-600">{{ $item->book->author }}</p>
                                <p class="text-xs mt-1">Jumlah: {{ $item->quantity }}</p>
                            </div>
                        </div>
                    @endforeach

                    {{-- tombol perpanjang --}}
                    @if($loan->status === 'dipinjam' && !$loan->is_extended)
                        <form class="mt-3" method="POST" action="{{ route('loans.extend',$loan) }}">
                            @csrf
                            <button class="btn-primary text-xs py-2">Perpanjang 7 hari</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
