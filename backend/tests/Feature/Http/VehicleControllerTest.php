<?php

namespace Tests\Feature\Http;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_own_vehicles(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        Vehicle::factory()->for($user)->create();

        $response = $this->actingAs($user)->getJson('/api/vehicles');

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['id' => $vehicle->id]);
    }

    public function test_user_only_sees_own_vehicles(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Vehicle::factory()->for($other)->create();

        $response = $this->actingAs($user)->getJson('/api/vehicles');

        $response->assertOk()->assertJsonCount(0);
    }

    public function test_user_can_create_a_vehicle(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/vehicles', [
            'brand' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2020,
            'color' => 'Red',
            'license_plate' => 'ABC123',
        ]);

        $response->assertCreated()
            ->assertJsonFragment([
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2020,
                'color' => 'Red',
                'license_plate' => 'ABC123',
            ]);

        $this->assertDatabaseHas('vehicles', [
            'user_id' => $user->id,
            'license_plate' => 'ABC123',
        ]);
    }

    public function test_license_plate_is_uppercased_and_spaces_removed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/vehicles', [
            'brand' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2020,
            'color' => 'Red',
            'license_plate' => ' abc 123 ',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('vehicles', [
            'license_plate' => 'ABC123',
        ]);
    }

    public function test_duplicate_license_plate_is_rejected(): void
    {
        $user = User::factory()->create();
        Vehicle::factory()->for($user)->create(['license_plate' => 'ABC123']);

        $response = $this->actingAs($user)->postJson('/api/vehicles', [
            'brand' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2020,
            'color' => 'Red',
            'license_plate' => 'ABC123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['license_plate']);
    }

    public function test_user_can_view_own_vehicle(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $response = $this->actingAs($user)->getJson("/api/vehicles/{$vehicle->id}");

        $response->assertOk()
            ->assertJsonFragment(['id' => $vehicle->id]);
    }

    public function test_user_cannot_view_others_vehicle(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();

        $response = $this->actingAs($user)->getJson("/api/vehicles/{$vehicle->id}");

        $response->assertForbidden();
    }

    public function test_user_can_update_own_vehicle(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $response = $this->actingAs($user)->putJson("/api/vehicles/{$vehicle->id}", [
            'color' => 'Blue',
        ]);

        $response->assertOk()
            ->assertJsonFragment(['color' => 'Blue']);
    }

    public function test_user_cannot_update_others_vehicle(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();

        $response = $this->actingAs($user)->putJson("/api/vehicles/{$vehicle->id}", [
            'color' => 'Blue',
        ]);

        $response->assertForbidden();
    }

    public function test_user_can_delete_own_vehicle(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $response = $this->actingAs($user)->deleteJson("/api/vehicles/{$vehicle->id}");

        $response->assertNoContent();
        $this->assertSoftDeleted($vehicle);
    }

    public function test_user_cannot_delete_others_vehicle(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();

        $response = $this->actingAs($user)->deleteJson("/api/vehicles/{$vehicle->id}");

        $response->assertForbidden();
        $this->assertNotSoftDeleted($vehicle);
    }
}
