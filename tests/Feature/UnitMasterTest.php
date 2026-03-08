<?php

namespace Tests\Feature;

use App\Models\UnitMaster;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitMasterTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_unit_list_page_loads(): void
    {
        $response = $this->actingAs($this->user)->get('/master/units');

        $response->assertStatus(200);
        $response->assertSee('Unit Master Data');
    }

    public function test_can_create_unit_successfully(): void
    {
        $response = $this->actingAs($this->user)->post('/master/units', [
            'name' => 'grams',
        ]);

        $response->assertRedirect(route('master.units.index'));
        $this->assertDatabaseHas('unit_masters', ['name' => 'grams']);
    }

    public function test_duplicate_unit_name_fails_validation(): void
    {
        UnitMaster::create(['name' => 'cups']);

        $response = $this->actingAs($this->user)->post('/master/units', [
            'name' => 'cups',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_cannot_create_unit_without_name(): void
    {
        $response = $this->actingAs($this->user)->post('/master/units', [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
    }
}
