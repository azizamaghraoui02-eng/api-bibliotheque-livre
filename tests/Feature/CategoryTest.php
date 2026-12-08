<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->admin()->create());
    }

    public function test_categories_can_be_listed(): void
    {
        Category::factory()->count(3)->create();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_a_category_can_be_created(): void
    {
        $this->postJson('/api/categories', [
            'name' => 'Roman',
            'description' => 'Œuvres de fiction.',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Roman');

        $this->assertDatabaseHas('categories', ['name' => 'Roman']);
    }

    public function test_a_category_name_must_be_unique(): void
    {
        Category::factory()->create(['name' => 'Roman']);

        $this->postJson('/api/categories', ['name' => 'Roman'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_a_category_can_be_displayed(): void
    {
        $category = Category::factory()->create();

        $this->getJson("/api/categories/{$category->id}")
            ->assertOk()
            ->assertJsonPath('data.name', $category->name);
    }

    public function test_a_category_can_be_updated(): void
    {
        $category = Category::factory()->create(['name' => 'Ancien nom']);

        $this->putJson("/api/categories/{$category->id}", [
            'name' => 'Nouveau nom',
            'description' => 'Description mise à jour.',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Nouveau nom');
    }

    public function test_a_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->deleteJson("/api/categories/{$category->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_routes_require_authentication(): void
    {
        auth()->forgetGuards();

        $this->postJson('/api/categories', ['name' => 'Roman'])
            ->assertUnauthorized();
    }
}
