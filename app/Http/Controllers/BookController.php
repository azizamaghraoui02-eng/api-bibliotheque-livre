<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::query()
            ->with(['category', 'author'])
            ->latest()
            ->get();

        return response()->json($books);
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        $book->load(['category', 'author']);

        return response()->json($book, 201);
    }

    public function show(Book $book): JsonResponse
    {
        $book->load(['category', 'author']);

        return response()->json($book);
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());
        $book->load(['category', 'author']);

        return response()->json($book);
    }

    public function destroy(Book $book): Response
    {
        $book->delete();

        return response()->noContent();
    }
}
