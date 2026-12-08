<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_always_creates_a_regular_user(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Faux admin',
            'email' => 'faux-admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertCreated()
            ->assertJsonPath('user.role', 'user');

        $this->assertDatabaseHas('users', [
            'email' => 'faux-admin@example.com',
            'role' => 'user',
        ]);
    }

    public function test_an_admin_can_manage_categories(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/categories', ['name' => 'Roman'])
            ->assertCreated();
    }

    public function test_a_regular_user_cannot_manage_categories(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/categories', ['name' => 'Roman'])
            ->assertForbidden();
    }

    public function test_a_regular_user_cannot_manage_books(): void
    {
        $book = Book::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/books/{$book->id}", [
            'title' => 'Modification interdite',
            'isbn' => $book->isbn,
            'category_id' => $book->category_id,
            'author_id' => $book->author_id,
        ])->assertForbidden();

        $this->deleteJson("/api/books/{$book->id}")
            ->assertForbidden();
    }

    public function test_a_regular_user_can_read_books_categories_and_authors(): void
    {
        $book = Book::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/books')->assertOk();
        $this->getJson('/api/categories')->assertOk();
        $this->getJson('/api/authors')->assertOk();
        $this->getJson("/api/books/{$book->id}")->assertOk();
    }

    public function test_an_administrator_keeps_access_to_read_routes(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->getJson('/api/categories')->assertOk();
        $this->getJson("/api/categories/{$category->id}")->assertOk();
    }
}
