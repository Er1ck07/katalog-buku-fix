<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // Search by title or author
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter by genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->input('genre'));
        }

        $books = $query->latest()->get();

        // Get unique genres for filter dropdown
        $genres = Book::whereNotNull('genre')
            ->where('genre', '!=', '')
            ->distinct()
            ->pluck('genre')
            ->sort()
            ->values();

        return view('books.index', compact('books', 'genres'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'isbn'        => 'nullable|string|max:13|unique:books,isbn',
            'year'        => 'nullable|integer|min:1000|max:' . (date('Y') + 1),
            'genre'       => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|url|max:500',
        ]);

        Book::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil ditambahkan!',
                'book'    => Book::latest()->first(),
            ]);
        }

        return to_route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }
}