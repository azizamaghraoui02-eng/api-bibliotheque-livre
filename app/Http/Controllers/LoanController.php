<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Resources\LoanResource;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $loans = $request->user()
            ->loans()
            ->with(['book.category', 'book.author'])
            ->latest()
            ->get();

        return LoanResource::collection($loans);
    }

    public function store(StoreLoanRequest $request): JsonResponse
    {
        $loan = DB::transaction(function () use ($request): Loan {
            $book = Book::query()->lockForUpdate()->findOrFail($request->validated('book_id'));

            if (! $book->available || $book->loans()->whereNull('returned_at')->exists()) {
                abort(409, 'Ce livre est déjà emprunté.');
            }

            $book->update(['available' => false]);

            return Loan::create([
                'user_id' => $request->user()->id,
                'book_id' => $book->id,
                'borrowed_at' => now(),
                'due_at' => now()->addDays(Loan::LOAN_DURATION_DAYS),
            ])->load(['book.category', 'book.author']);
        });

        return LoanResource::make($loan)->response()->setStatusCode(201);
    }

    public function show(Request $request, Loan $loan): LoanResource
    {
        $this->ensureLoanBelongsToUser($request, $loan);

        $loan->load(['book.category', 'book.author']);

        return LoanResource::make($loan);
    }

    public function returnBook(Request $request, Loan $loan): LoanResource|JsonResponse
    {
        $this->ensureLoanBelongsToUser($request, $loan);

        if (! $loan->isActive()) {
            return response()->json([
                'message' => 'Ce livre a déjà été retourné.',
            ], 422);
        }

        DB::transaction(function () use ($loan): void {
            $loan->update(['returned_at' => now()]);
            $loan->book()->update(['available' => true]);
        });

        $loan->load(['book.category', 'book.author']);

        return LoanResource::make($loan);
    }

    private function ensureLoanBelongsToUser(Request $request, Loan $loan): void
    {
        abort_unless($loan->user_id === $request->user()->id, 403, 'Vous ne pouvez pas accéder à cet emprunt.');
    }
}
