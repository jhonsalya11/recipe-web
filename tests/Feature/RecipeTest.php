<?php

namespace Tests\Feature;

use App\Models\IngredientMaster;
use App\Models\Recipe;
use App\Models\UnitMaster;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_homepage_shows_recipes_list(): void
    {
        $recipe = Recipe::create(['title' => 'Test Recipe', 'description' => 'A test recipe']);

        $response = $this->actingAs($this->user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Test Recipe');
    }

    public function test_homepage_shows_empty_state_when_no_recipes(): void
    {
        $response = $this->actingAs($this->user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('No recipes yet!');
    }

    public function test_create_recipe_page_loads(): void
    {
        $response = $this->actingAs($this->user)->get('/recipes/create');

        $response->assertStatus(200);
        $response->assertSee('Create New Recipe');
    }

    public function test_can_create_recipe_with_valid_data(): void
    {
        $ingredient = IngredientMaster::create(['name' => 'Chicken', 'type' => 'protein']);
        $unit = UnitMaster::create(['name' => 'grams']);

        $response = $this->actingAs($this->user)->post('/recipes', [
            'title'       => 'My New Recipe',
            'description' => 'A delicious meal',
            'ingredients' => [
                [
                    'ingredient_master_id' => $ingredient->id,
                    'quantity'             => 500,
                    'unit_master_id'       => $unit->id,
                ],
            ],
            'steps' => [
                ['instruction' => 'Cook the chicken.'],
                ['instruction' => 'Serve on a plate.'],
            ],
        ]);

        $recipe = Recipe::first();

        $this->assertNotNull($recipe);
        $this->assertEquals('My New Recipe', $recipe->title);
        $this->assertCount(1, $recipe->ingredients);
        $this->assertCount(2, $recipe->steps);

        $response->assertRedirect(route('recipes.show', $recipe));
    }

    public function test_create_recipe_fails_without_title(): void
    {
        $response = $this->actingAs($this->user)->post('/recipes', [
            'description' => 'Missing title',
            'ingredients' => [],
            'steps'       => [],
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_create_recipe_fails_without_ingredients(): void
    {
        $response = $this->actingAs($this->user)->post('/recipes', [
            'title'       => 'No Ingredients Recipe',
            'ingredients' => [],
            'steps'       => [['instruction' => 'Do something']],
        ]);

        $response->assertSessionHasErrors('ingredients');
    }

    public function test_create_recipe_fails_without_steps(): void
    {
        $ingredient = IngredientMaster::create(['name' => 'Rice', 'type' => 'vegetable']);
        $unit = UnitMaster::create(['name' => 'cups']);

        $response = $this->actingAs($this->user)->post('/recipes', [
            'title'       => 'No Steps Recipe',
            'ingredients' => [
                ['ingredient_master_id' => $ingredient->id, 'quantity' => 1, 'unit_master_id' => $unit->id],
            ],
            'steps' => [],
        ]);

        $response->assertSessionHasErrors('steps');
    }

    public function test_recipe_detail_page_shows_full_info(): void
    {
        $ingredient = IngredientMaster::create(['name' => 'Onion', 'type' => 'vegetable']);
        $unit = UnitMaster::create(['name' => 'pieces']);
        $recipe = Recipe::create(['title' => 'Onion Soup', 'description' => 'Warm and comforting']);
        $recipe->ingredients()->create(['ingredient_master_id' => $ingredient->id, 'quantity' => 3, 'unit_master_id' => $unit->id]);
        $recipe->steps()->create(['step_number' => 1, 'instruction' => 'Chop onions.']);

        $response = $this->actingAs($this->user)->get('/recipes/' . $recipe->id);

        $response->assertStatus(200);
        $response->assertSee('Onion Soup');
        $response->assertSee('Warm and comforting');
        $response->assertSee('Onion');
        $response->assertSee('Chop onions.');
    }

    public function test_nonexistent_recipe_returns_404(): void
    {
        $response = $this->actingAs($this->user)->get('/recipes/999');

        $response->assertStatus(404);
    }
}
