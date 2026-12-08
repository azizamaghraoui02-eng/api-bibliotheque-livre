<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->admin()->create());
    }

    public function test_authors_can_be_listed(): void
    {
        Author::factory()->count(3)->create();

        $this->getJson('/api/authors')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_an_author_can_be_created(): void
    {
        $this->postJson('/api/authors', [
            'name' => 'Victor Hugo',
            'biography' => 'Écrivain français.',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Victor Hugo');

        $this->assertDatabaseHas('authors', ['name' => 'Victor Hugo']);
    }

    public function test_an_author_name_must_be_unique(): void
    {
        Author::factory()->create(['name' => 'Victor Hugo']);

        $this->postJson('/api/authors', ['name' => 'Victor Hugo'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_an_author_can_be_displayed(): void
    {
        $author = Author::factory()->create();

        $this->getJson("/api/authors/{$author->id}")
            ->assertOk()
            ->assertJsonPath('data.name', $author->name);
    }

    public function test_an_author_can_be_updated(): void
    {
        $author = Author::factory()->create(['name' => 'Ancien nom']);

        $this->putJson("/api/authors/{$author->id}", [
            'name' => 'Nouveau nom',
            'biography' => 'Biographie mise à jour.',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Nouveau nom');
    }

    public function test_an_author_can_be_deleted(): void
    {
        $author = Author::factory()->create();

        $this->deleteJson("/api/authors/{$author->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }
}
