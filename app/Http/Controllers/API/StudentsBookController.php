<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Book;

class StudentsBookController extends Controller
{
    // GET /api/student/books
    public function index()
    {
        $books = Book::where('status', 'published')
            ->orderBy('title')
            ->get();

        return response()->json($books);
    }

    // GET /api/student/books/{book}
    public function show(Book $book)
    {
        // Optionally increment downloads when student opens
        $book->increment('downloads');

        return response()->json($book);
    }
}

