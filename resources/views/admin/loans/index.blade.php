@extends('layouts.app')

@section('title','Kelola Peminjaman')

@section('content')
<div class="px-6 md:px-10 py-8 max-w-6xl mx-auto">

    <h1 class="text-2xl font-bold text-[var(--primary-dark)] mb-4">
        Kelola Peminjaman
    </h1>

    @if(session('success'))
        <p class="text-sm text-green-600 mb-3">{{ session('success') }}</p>
    @endif

    <div class="card overflow-x-auto">
        <table class="w-full text-xs md:text-sm text-center">
            <thead>
                <tr class="border-b">
                    <th class="py-2 px-2">ID Peminjaman</th>
                    <th class="py-2 px-2">User</th>
                    <th class="py-2 px-2">Periode</th>
                    <th class="py-2 px-2">Status</th>
                    <th class="py-2 px-2">Buku</th>
                    <th class="py-2 px-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr class="border-b align-top">
                        <td class="py-2 px-2 font-semibold">
                            {{ $loan->loan_code }}
                        </td>
                        <td class="py-2 px-2">
                            <div class="text-sm font-semibold">{{ $loan->user->name }}</div>
                            <div class="text-[11px] text-gray-500">{{ $loan->user->email }}</div>
                        </td>
                        <td class="py-2 px-2 text-xs">
                            {{ $loan->borrow_date->format('d M Y') }}<br>
                            s/d {{ $loan->due_date->format('d M Y') }}
                            @if($loan->return_date)
                                <br><span class="text-[11px] text-gray-500">
                                    Kembali: {{ $loan->return_date->format('d M Y') }}
                                </span>
                            @endif
                        </td>
                        <td class="py-2 px-2 text-xs">
                            <span class="inline-block px-3 py-1 rounded-full text-xs
                                @if($loan->status === 'diajukan') bg-yellow-100 text-yellow-800
                                @elseif($loan->status === 'dipinjam') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800
                                @endif
                            ">
                                {{ ucfirst($loan->status) }}
                            </span>
                            @if($loan->is_extended)
                                <div class="text-[10px] text-gray-500 mt-1">Sudah diperpanjang</div>
                            @endif
                        </td>
                        <td class="py-2 px-2 text-xs">
                            @foreach($loan->items as $item)
                                <div class="mb-1">
                                    <span class="font-semibold">{{ $item->book->title }}</span>
                                    <span class="text-[11px] text-gray-500">
                                        ({{ $item->quantity }}x)
                                    </span>
                                </div>
                            @endforeach
                        </td>
                        <td class="py-2 px-2">
                            <form method="POST" action="{{ route('admin.loans.status',$loan) }}"
                                  class="inline-flex flex-col items-stretch gap-2">
                                @csrf
                                <select name="status"
                                        class="border rounded-full px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[var(--primary)]">
                                    <option value="diajukan" {{ $loan->status==='diajukan'?'selected':'' }}>Diajukan</option>
                                    <option value="dipinjam" {{ $loan->status==='dipinjam'?'selected':'' }}>Dipinjam</option>
                                    <option value="dikembalikan" {{ $loan->status==='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                                </select>
                                <button class="px-3 py-1.5 rounded-full text-xs font-semibold bg-[var(--primary)] text-white hover:bg-[var(--primary-dark)]">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-xs text-gray-500">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection
