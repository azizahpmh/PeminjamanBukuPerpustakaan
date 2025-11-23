<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // USER & ADMIN - semua boleh lihat buku
    public function index()
    {
        $books = Book::paginate(12);
        return view('books.index', compact('books'));
    }

    public function show(Book $book)
    {
        $reviews = $book->reviews()->with('user')->latest()->get();
        return view('books.show', compact('book', 'reviews'));
    }

    public function search(Request $request)
    {
        $q = $request->input('q');

        $books = Book::when($q, function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('author', 'like', "%{$q}%");
            })
            ->paginate(12);

        return view('books.index', compact('books', 'q'));
    }

    // ADMIN
    public function adminIndex()
    {
        $books = Book::orderBy('title')->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $genres = $this->genreOptions();
        return view('admin.books.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'published_at' => 'nullable|date',
            'synopsis'     => 'nullable|string',
            'quantity'     => 'required|integer|min:0',
            'genres'       => 'required|array',
            'cover'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('book_covers', 'public');
            $data['cover_path'] = $path;
        }

        $data['genres'] = $data['genres'] ?? [];

        Book::create($data);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $genres = $this->genreOptions();
        return view('admin.books.edit', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'published_at' => 'nullable|date',
            'synopsis'     => 'nullable|string',
            'quantity'     => 'required|integer|min:0',
            'genres'       => 'nullable|array',
            'cover'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('book_covers', 'public');
            $data['cover_path'] = $path;
        }

        if (isset($data['genres'])) {
            $data['genres'] = $data['genres'];
        }

        $book->update($data);

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success', 'Buku dihapus.');
    }

    private function genreOptions()
    {
        return [
            'fiksi','romansa','fantasi','fiksi ilmiah','misteri','horor','aksi','petualangan',
            'fiksi sejarah','non-fiksi','biografi','sejarah','pengembangan diri','sains',
            'buku panduan','ensiklopedia','jurnalisme','teknologi','kesehatan','fiksi penggemar',
            'komik','novel','humor','buku pelajaran',
        ];
    }
}
