<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AuthorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Author::query()->orderBy('name')->get());
    }

    public function store(StoreAuthorRequest $request): JsonResponse
    {
        $author = Author::create($request->validated());

        return response()->json($author, 201);
    }

    public function show(Author $author): JsonResponse
    {
        return response()->json($author);
    }

    public function update(UpdateAuthorRequest $request, Author $author): JsonResponse
    {
        $author->update($request->validated());

        return response()->json($author);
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
