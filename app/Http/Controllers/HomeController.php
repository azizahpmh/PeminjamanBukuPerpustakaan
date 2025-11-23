<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // TOP 10 BUKU (tetap sama: berdasarkan rating & borrow_count)
        $topBooks = Book::orderByDesc('avg_rating')
            ->orderByDesc('borrow_count')
            ->take(10)
            ->get();

        // =========================
        // REKOMENDASI PERSONALIZED
        // =========================
        // Algoritma:
        // 1. Ambil semua peminjaman user dengan status "dipinjam" atau "dikembalikan"
        // 2. Hitung genre yang paling sering muncul (dikalikan jumlah buku yang dipinjam)
        // 3. Ambil maksimal 3 genre teratas
        // 4. Cari buku-buku lain yang memiliki genre tersebut, urut berdasarkan rating
        //    => inilah "Rekomendasi Untuk Anda"

        $genreCounts = [];

        $historyLoans = Loan::where('user_id', $user->id)
            ->whereIn('status', ['dipinjam', 'dikembalikan'])
            ->with('items.book') // pastikan relasi items & book sudah ada di model Loan
            ->get();

        foreach ($historyLoans as $loan) {
            foreach ($loan->items as $item) {
                $book = $item->book;
                if (!$book) {
                    continue;
                }

                $genres = $book->genres ?? [];
                foreach ($genres as $g) {
                    $genreCounts[$g] = ($genreCounts[$g] ?? 0) + $item->quantity;
                }
            }
        }

        // Urutkan genre paling sering dipinjam
        arsort($genreCounts);
        $favGenres = array_slice(array_keys($genreCounts), 0, 3);

        // Ambil rekomendasi berdasarkan genre favorit
        if (!empty($favGenres)) {
            $recommendations = Book::where(function ($q) use ($favGenres) {
                    foreach ($favGenres as $g) {
                        $q->orWhereJsonContains('genres', $g);
                    }
                })
                ->orderByDesc('avg_rating')
                ->take(10)
                ->get();
        } else {
            // Jika belum pernah pinjam buku sama sekali, belum ada rekomendasi personal
            $recommendations = collect();
        }

        // =========================
        // PENGINGAT PEMINJAMAN
        // =========================
        $loans = Loan::where('user_id', $user->id)
            ->whereIn('status', ['diajukan', 'dipinjam'])
            ->get();

        $reminders = $loans->filter(function ($loan) {
            $daysLeft = now()->diffInDays($loan->due_date, false);
            return $daysLeft <= 2; // 2 hari lagi atau sudah lewat
        });

        return view('home', compact('topBooks', 'recommendations', 'reminders'));
    }

    public function profile()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalBooks  = Book::count();
            $totalLoans  = Loan::count();
            $activeLoans = Loan::whereIn('status', ['diajukan', 'dipinjam'])->count();

            return view('admin.profile', compact('user', 'totalBooks', 'totalLoans', 'activeLoans'));
        }

        $totalLoans = Loan::where('user_id', $user->id)->count();
        $activeLoans = Loan::where('user_id', $user->id)
            ->whereIn('status', ['diajukan', 'dipinjam'])
            ->count();

        return view('user.profile', compact('user', 'totalLoans', 'activeLoans'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Aturan berbeda untuk user & admin soal identity_number
        if ($user->role === 'user') {
            $rules = [
                'name'            => 'required|string|max:255',
                'email'           => 'required|email|unique:users,email,' . $user->id,
                'phone'           => 'nullable|string|max:50',
                'identity_number' => 'required|digits:16|unique:users,identity_number,' . $user->id,
            ];

            $messages = [
                'name.required'            => 'Nama wajib diisi.',
                'email.required'           => 'Email wajib diisi.',
                'email.email'              => 'Format email tidak valid.',
                'email.unique'             => 'Email sudah digunakan pengguna lain.',
                'identity_number.required' => 'NIK wajib diisi.',
                'identity_number.digits'   => 'NIK harus berisi tepat 16 digit angka.',
                'identity_number.unique'   => 'NIK sudah terdaftar oleh pengguna lain.',
            ];
        } else {
            $rules = [
                'name'            => 'required|string|max:255',
                'email'           => 'required|email|unique:users,email,' . $user->id,
                'phone'           => 'nullable|string|max:50',
                'identity_number' => 'nullable|string|max:100',
            ];

            $messages = [
                'name.required'  => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email'    => 'Format email tidak valid.',
                'email.unique'   => 'Email sudah digunakan pengguna lain.',
            ];
        }

        $data = $request->validate($rules, $messages);

        $user->update($data);

        return back()->with('profile_success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $messages = [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak sesuai.',
        ];

        $data = $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], $messages);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama yang Anda masukkan tidak sesuai.',
            ])->withInput()
              ->with('password_error', true);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return back()->with('password_success', 'Password berhasil diubah.');
    }
}
