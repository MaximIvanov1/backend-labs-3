<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Http\Request;

class BookService
{
    public function getAllBooks(Request $request)
    {
        $query = Book::query();

        if ($request->has('sort_by')) {
            $sortField = $request->get('sort_by');
            $sortOrder = $request->get('order', 'asc');
            $query->orderBy($sortField, $sortOrder);
        }

        return $query->paginate(10);
    }

    public function createBook(array $data)
    {
        return Book::create($data);
    }


    public function updateBook(Book $book, array $data)
    {
        $book->update($data);
        return $book;
    }


    public function deleteBook(Book $book)
    {
        return $book->delete();
    }
}
