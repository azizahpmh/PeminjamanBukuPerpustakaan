<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Loan;
use App\Models\LoanItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    private function generateLoanCode(): string
    {
        do {
            $code = Str::upper(Str::random(8));
        } while (Loan::where('loan_code', $code)->exists());

        return $code;
    }

    public function submitFromCart(Request $request)
    {
        $user = Auth::user();

        $cartItems = Cart::where('user_id', $user->id)
            ->with('book')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $borrowDate = now();
        $dueDate    = now()->addDays(14);

        $loan = Loan::create([
            'loan_code'   => $this->generateLoanCode(),
            'user_id'     => $user->id,
            'borrow_date' => $borrowDate,
            'due_date'    => $dueDate,
            'status'      => 'diajukan',
        ]);

        foreach ($cartItems as $item) {
            LoanItem::create([
                'loan_id'  => $loan->id,
                'book_id'  => $item->book_id,
                'quantity' => $item->quantity,
            ]);
        }

        $genreStatsJson = $request->cookie('librarium_genre_stats');
        $stats = $genreStatsJson ? json_decode($genreStatsJson, true) : [];

        foreach ($cartItems as $item) {
            foreach ($item->book->genres ?? [] as $g) {
                $stats[$g] = ($stats[$g] ?? 0) + 1;
            }
        }

        Cart::where('user_id', $user->id)->delete();

        return redirect()
            ->route('loans.user')
            ->cookie('librarium_genre_stats', json_encode($stats), 60 * 24 * 30)
            ->with('success', 'Peminjaman diajukan. Tunjukkan ID: '.$loan->loan_code.' ke admin saat mengambil buku.');
    }

    public function userLoans()
    {
        $loans = Loan::where('user_id', Auth::id())
            ->with('items.book')
            ->latest()
            ->get();

        return view('loans.user', compact('loans'));
    }

    public function extend(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($loan->is_extended) {
            return back()->with('error', 'Peminjaman sudah pernah diperpanjang.');
        }

        if ($loan->status !== 'dipinjam') {
            return back()->with('error', 'Hanya peminjaman aktif yang dapat diperpanjang.');
        }

        $loan->due_date    = $loan->due_date->addDays(7);
        $loan->is_extended = true;
        $loan->save();

        return back()->with('success', 'Peminjaman diperpanjang 7 hari.');
    }

    public function adminIndex()
    {
        $loans = Loan::with('user', 'items.book')
            ->latest()
            ->paginate(20);

        return view('admin.loans.index', compact('loans'));
    }

    public function updateStatus(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'status' => 'required|in:diajukan,dipinjam,dikembalikan',
        ]);

        $oldStatus = $loan->status;
        $loan->status = $data['status'];

        if ($data['status'] === 'dipinjam' && $oldStatus !== 'dipinjam') {
            foreach ($loan->items as $item) {
                $book = $item->book;
                $book->quantity     = max(0, $book->quantity - $item->quantity);
                $book->borrow_count = $book->borrow_count + $item->quantity;
                $book->save();
            }
        }

        if ($data['status'] === 'dikembalikan' && !$loan->return_date) {
            $loan->return_date = now();

            foreach ($loan->items as $item) {
                $book = $item->book;
                $book->quantity = $book->quantity + $item->quantity;
                $book->save();
            }
        }

        $loan->save();

        return back()->with('success', 'Status peminjaman diperbarui.');
    }
}
