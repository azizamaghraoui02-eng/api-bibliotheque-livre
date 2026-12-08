<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $books = Book::query()
            ->with(['category', 'author'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $query->where('title', 'like', '%'.$request->string('search')->trim().'%');
            })
            ->when($request->filled('category_id'), function ($query) use ($request): void {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('author_id'), function ($query) use ($request): void {
                $query->where('author_id', $request->integer('author_id'));
            })
            ->when($request->has('available'), function ($query) use ($request): void {
                $query->where('available', $request->boolean('available'));
            })
            ->latest()
            ->paginate(min(max($request->integer('per_page', 10), 1), 100))
            ->withQueryString();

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
