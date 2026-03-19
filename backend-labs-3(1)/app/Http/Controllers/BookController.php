<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }


    public function index(Request $request)
    {
        $books = $this->bookService->getAllBooks($request);
        return BookResource::collection($books);
    }


    public function store(StoreBookRequest $request)
    {
        $validated = $request->validated();
        $book = $this->bookService->createBook($validated);
        return new BookResource($book);
    }

    public function show(Book $book)
    {
        return new BookResource($book);
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $validated = $request->validated();
        $updatedBook = $this->bookService->updateBook($book, $validated);

        return new BookResource($updatedBook);
    }
    public function destroy(Book $book)
    {
        $this->bookService->deleteBook($book);
        return response()->noContent();
    }
}