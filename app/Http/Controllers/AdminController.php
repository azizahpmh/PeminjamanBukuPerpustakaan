<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks  = Book::count();
        $totalLoans  = Loan::count();
        $activeLoans = Loan::whereIn('status', ['diajukan', 'dipinjam'])->count();

        return view('admin.dashboard', compact('totalBooks', 'totalLoans', 'activeLoans'));
    }
}
