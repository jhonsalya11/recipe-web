<?php

namespace Tests\Feature;

use App\Models\IngredientMaster;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientMasterTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_ingredient_list_page_loads(): void
    {
        $response = $this->actingAs($this->user)->get('/master/ingredients');

        $response->assertStatus(200);
        $response->assertSee('Ingredient Master Data');
    }

    public function test_can_create_ingredient_with_valid_type(): void
    {
        $response = $this->actingAs($this->user)->post('/master/ingredients', [
            'name' => 'Chicken Breast',
            'type' => 'protein',
        ]);

        $response->assertRedirect(route('master.ingredients.index'));
        $this->assertDatabaseHas('ingredient_masters', [
            'name' => 'Chicken Breast',
            'type' => 'protein',
        ]);
    }

    public function test_cannot_create_ingredient_with_invalid_type(): void
    {
        $response = $this->actingAs($this->user)->post('/master/ingredients', [
            'name' => 'Chocolate',
            'type' => 'dessert',
        ]);

        $response->assertSessionHasErrors('type');
        $this->assertDatabaseMissing('ingredient_masters', ['name' => 'Chocolate']);
    }

    public function test_cannot_create_ingredient_without_name(): void
    {
        $response = $this->actingAs($this->user)->post('/master/ingredients', [
            'name' => '',
            'type' => 'protein',
        ]);

        $response->assertSessionHasErrors('name');
    }
}
