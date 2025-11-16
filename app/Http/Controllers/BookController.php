<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Controller; 

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Search by title or author
        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        // Filter by category
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        // Filter by availability
        if ($request->input('available') === '1') {
            $query->where('available_copies', '>', 0);
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = Book::distinct('category')->whereNotNull('category')->pluck('category');

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|string',
            'pages' => 'nullable|integer',
            'category' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'available_copies' => 'nullable|integer|min:0',
            'total_copies' => 'nullable|integer|min:1',
        ]);

        $book = Book::create($validated);

        return Redirect::route('books.show', $book->id)->with('success', 'Book created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|string',
            'pages' => 'nullable|integer',
            'category' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'available_copies' => 'nullable|integer|min:0',
            'total_copies' => 'nullable|integer|min:1',
        ]);

        $book->update($validated);

        return Redirect::route('books.show', $book->id)->with('success', 'Book updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return Redirect::route('books.index')->with('success', 'Book deleted');
    }
}
