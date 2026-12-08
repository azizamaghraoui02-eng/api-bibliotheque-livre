<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->create());
    }

    public function test_books_can_be_searched_by_title(): void
    {
        Book::factory()->create(['title' => 'Le Petit Prince']);
        Book::factory()->create(['title' => 'Les Misérables']);

        $this->getJson('/api/books?search=Petit')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Le Petit Prince');
    }

    public function test_books_can_be_filtered_by_category(): void
    {
        $category = Category::factory()->create();
        Book::factory()->count(2)->create(['category_id' => $category->id]);
        Book::factory()->create();

        $this->getJson("/api/books?category_id={$category->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_books_can_be_filtered_by_author(): void
    {
        $author = Author::factory()->create();
        Book::factory()->count(2)->create(['author_id' => $author->id]);
        Book::factory()->create();

        $this->getJson("/api/books?author_id={$author->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_books_can_be_filtered_by_availability(): void
    {
        Book::factory()->create(['available' => true]);
        Book::factory()->create(['available' => false]);

        $this->getJson('/api/books?available=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.available', true);
    }

    public function test_books_are_paginated_by_ten(): void
    {
        Book::factory()->count(12)->create();

        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.last_page', 2);

        $this->getJson('/api/books?page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_the_page_size_can_be_customized(): void
    {
        Book::factory()->count(8)->create();

        $this->getJson('/api/books?per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.per_page', 5);
    }
}
