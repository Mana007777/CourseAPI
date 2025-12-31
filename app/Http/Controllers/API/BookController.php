<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Controllers\Controller;
class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = Book::with('category');
        if ($request->filled('search')) {
            $q->where('title','like',"%{$request->search}%");
        }
        $books = $q->paginate(12);
        return response()->json($books);
    }
        public function show($id)
    {
        $book = Book::with('category')->find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json($book);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'author'=>'nullable|string',
            'category_id'=>'nullable|exists:categories,id',
            'published_date'=>'nullable|date',
            'file_url'=>'nullable|url',
            'status'=>'nullable|string',
        ]);
        $book = Book::create($data);
        return response()->json($book,201);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($request->only(['title','author','category_id','published_date','file_url','status']));
        return response()->json($book);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(['message'=>'Book removed']);
    }
}
