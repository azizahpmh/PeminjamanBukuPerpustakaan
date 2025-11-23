<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LoanItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $user = Auth::user();

        $hasLoan = LoanItem::where('book_id', $book->id)
            ->whereHas('loan', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('status', 'dikembalikan');
            })
            ->exists();

        if (!$hasLoan) {
            return back()->with('error', 'Anda hanya bisa review buku yang pernah dipinjam dan dikembalikan.');
        }

        Review::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $book->id],
            $data
        );

        $book->avg_rating   = $book->reviews()->avg('rating');
        $book->rating_count = $book->reviews()->count();
        $book->save();

        return back()->with('success', 'Terima kasih atas review Anda.');
    }
}
