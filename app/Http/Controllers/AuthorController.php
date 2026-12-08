<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class AuthorController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $authors = Author::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();

        return AuthorResource::collection($authors);
    }

    public function store(StoreAuthorRequest $request): JsonResponse
    {
        $author = Author::create($request->validated());

        return AuthorResource::make($author)->response()->setStatusCode(201);
    }

    public function show(Author $author): AuthorResource
    {
        $author->loadCount('books');

        return AuthorResource::make($author);
    }

    public function update(UpdateAuthorRequest $request, Author $author): AuthorResource
    {
        $author->update($request->validated());

        return AuthorResource::make($author);
    }

    public function destroy(Author $author): JsonResponse|Response
    {
        if ($author->books()->exists()) {
            return response()->json([
                'message' => 'Cet auteur possède des livres et ne peut pas être supprimé.',
            ], 409);
        }

        $author->delete();

        return response()->noContent();
    }
}
