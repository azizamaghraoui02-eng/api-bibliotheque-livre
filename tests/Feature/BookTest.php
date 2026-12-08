<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->admin()->create());
    }

    public function test_books_can_be_listed_with_their_relations(): void
    {
        Book::factory()->create(['title' => 'Les Misérables']);

        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Les Misérables')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'isbn', 'available', 'category' => ['id', 'name'], 'author' => ['id', 'name']],
                ],
            ]);
    }

    public function test_a_book_can_be_created_with_its_category_and_author(): void
    {
        $category = Category::factory()->create(['name' => 'Roman']);
        $author = Author::factory()->create(['name' => 'Victor Hugo']);

        $this->postJson('/api/books', [
            'title' => 'Les Misérables',
            'isbn' => '9782070409228',
            'description' => 'Un classique de la littérature française.',
            'category_id' => $category->id,
            'author_id' => $author->id,
        ])->assertCreated()
            ->assertJsonPath('data.category.name', 'Roman')
            ->assertJsonPath('data.author.name', 'Victor Hugo');

        $this->assertDatabaseHas('books', ['isbn' => '9782070409228']);
    }

    public function test_book_relations_must_exist(): void
    {
        $this->postJson('/api/books', [
            'title' => 'Livre invalide',
            'isbn' => '9782070409229',
            'category_id' => 999,
            'author_id' => 999,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id', 'author_id']);
    }

    public function test_a_book_isbn_must_be_unique(): void
    {
        Book::factory()->create(['isbn' => '9782070409228']);

        $this->postJson('/api/books', [
            'title' => 'Doublon',
            'isbn' => '9782070409228',
            'category_id' => Category::factory()->create()->id,
            'author_id' => Author::factory()->create()->id,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['isbn']);
    }

    public function test_a_book_can_be_displayed(): void
    {
        $book = Book::factory()->create();

        $this->getJson("/api/books/{$book->id}")
            ->assertOk()
            ->assertJsonPath('data.title', $book->title)
            ->assertJsonPath('data.category.id', $book->category_id)
            ->assertJsonPath('data.author.id', $book->author_id);
    }

    public function test_a_book_can_be_updated(): void
    {
        $book = Book::factory()->create(['title' => 'Ancien titre']);

        $this->putJson("/api/books/{$book->id}", [
            'title' => 'Nouveau titre',
            'isbn' => $book->isbn,
            'category_id' => $book->category_id,
            'author_id' => $book->author_id,
        ])->assertOk()
            ->assertJsonPath('data.title', 'Nouveau titre');
    }

    public function test_a_book_can_be_deleted(): void
    {
        $book = Book::factory()->create();

        $this->deleteJson("/api/books/{$book->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_a_category_with_books_cannot_be_deleted(): void
    {
        $book = Book::factory()->create();

        $this->deleteJson("/api/categories/{$book->category_id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('categories', ['id' => $book->category_id]);
    }

    public function test_an_author_with_books_cannot_be_deleted(): void
    {
        $book = Book::factory()->create();

        $this->deleteJson("/api/authors/{$book->author_id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('authors', ['id' => $book->author_id]);
    }
}
