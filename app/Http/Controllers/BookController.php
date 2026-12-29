<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public const KATEGORI = ['Teknologi', 'Novel', 'Sains', 'Sejarah', 'Bisnis', 'Filsafat'];

    public function index(Request $request)
    {
        $q = $request->query('q');

        $books = Book::query()
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('judul', 'like', "%$q%")
                  ->orWhere('pengarang', 'like', "%$q%")
                  ->orWhere('isbn', 'like', "%$q%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('perpusDigital.books.index', compact('books', 'q'));
    }

    public function create()
    {
        return view('perpusDigital.books.create', ['kategori' => self::KATEGORI]);
    }

    public function store(Request $request)
    {
        Book::create($this->validated($request));
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('perpusDigital.books.edit', ['book' => $book, 'kategori' => self::KATEGORI]);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validated($request, $book->id));
        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'isbn'         => ['required', 'max:20', Rule::unique('books', 'isbn')->ignore($ignoreId)],
            'judul'        => ['required', 'max:200'],
            'pengarang'    => ['required', 'max:150'],
            'kategori'     => ['required', Rule::in(self::KATEGORI)],
            'tahun_terbit' => ['required', 'integer', 'between:1900,2100'],
        ]);
    }
}
