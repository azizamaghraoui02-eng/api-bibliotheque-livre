<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_a_user_can_borrow_an_available_book(): void
    {
        $book = Book::factory()->create(['available' => true]);

        $response = $this->postJson('/api/loans', ['book_id' => $book->id]);

        $response->assertCreated()
            ->assertJsonPath('data.book_id', $book->id)
            ->assertJsonPath('data.user_id', $this->user->id);

        $this->assertFalse($book->fresh()->available);

        $loan = Loan::firstOrFail();
        $this->assertNull($loan->returned_at);
        $this->assertTrue($loan->due_at->between(now()->addDays(13), now()->addDays(15)));
    }

    public function test_a_book_already_borrowed_cannot_be_borrowed_again(): void
    {
        $book = Book::factory()->create(['available' => true]);

        $this->postJson('/api/loans', ['book_id' => $book->id])->assertCreated();

        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/loans', ['book_id' => $book->id])
            ->assertStatus(409);
    }

    public function test_an_unavailable_book_cannot_be_borrowed(): void
    {
        $book = Book::factory()->create(['available' => false]);

        $this->postJson('/api/loans', ['book_id' => $book->id])
            ->assertStatus(409);
    }

    public function test_a_user_can_return_a_borrowed_book(): void
    {
        $book = Book::factory()->create(['available' => true]);
        $loan = $this->postJson('/api/loans', ['book_id' => $book->id])->json('data');

        $this->postJson("/api/loans/{$loan['id']}/return")
            ->assertOk()
            ->assertJsonPath('data.id', $loan['id']);

        $this->assertNotNull(Loan::findOrFail($loan['id'])->returned_at);
        $this->assertTrue($book->fresh()->available);
    }

    public function test_a_book_cannot_be_returned_twice(): void
    {
        $book = Book::factory()->create(['available' => true]);
        $loan = $this->postJson('/api/loans', ['book_id' => $book->id])->json('data');

        $this->postJson("/api/loans/{$loan['id']}/return")->assertOk();

        $this->postJson("/api/loans/{$loan['id']}/return")
            ->assertStatus(422);
    }

    public function test_a_user_cannot_return_another_users_loan(): void
    {
        $loan = Loan::factory()->create();

        $this->postJson("/api/loans/{$loan->id}/return")
            ->assertForbidden();
    }

    public function test_a_user_only_sees_their_own_loan_history(): void
    {
        Loan::factory()->create(['user_id' => $this->user->id]);
        Loan::factory()->create();

        $this->getJson('/api/loans')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.user_id', $this->user->id);
    }

    public function test_a_user_cannot_view_another_users_loan(): void
    {
        $loan = Loan::factory()->create();

        $this->getJson("/api/loans/{$loan->id}")
            ->assertForbidden();
    }
}
