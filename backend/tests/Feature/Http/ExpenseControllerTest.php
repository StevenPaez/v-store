<?php

namespace Tests\Feature\Http;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_own_vehicle_expenses(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        $expense = Expense::factory()->for($vehicle)->create();

        $response = $this->actingAs($user)->getJson("/api/vehicles/{$vehicle->id}/expenses");

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $expense->id]);
    }

    public function test_user_cannot_list_others_vehicle_expenses(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();

        $response = $this->actingAs($user)->getJson("/api/vehicles/{$vehicle->id}/expenses");

        $response->assertForbidden();
    }

    public function test_user_can_create_expense_on_own_vehicle(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $response = $this->actingAs($user)->postJson("/api/vehicles/{$vehicle->id}/expenses", [
            'type' => 'gasolina',
            'amount' => 150000.00,
            'date' => '2026-01-15',
        ]);

        $response->assertCreated()
            ->assertJsonFragment([
                'type' => 'gasolina',
                'amount' => 150000.00,
            ]);
    }

    public function test_user_cannot_create_expense_on_others_vehicle(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();

        $response = $this->actingAs($user)->postJson("/api/vehicles/{$vehicle->id}/expenses", [
            'type' => 'gasolina',
            'amount' => 150000.00,
            'date' => '2026-01-15',
        ]);

        $response->assertForbidden();
    }

    public function test_expense_type_must_be_valid_enum(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $response = $this->actingAs($user)->postJson("/api/vehicles/{$vehicle->id}/expenses", [
            'type' => 'invalid_type',
            'amount' => 10000.00,
            'date' => '2026-01-15',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['type']);
    }

    public function test_user_can_view_own_expense(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        $expense = Expense::factory()->for($vehicle)->create();

        $response = $this->actingAs($user)
            ->getJson("/api/vehicles/{$vehicle->id}/expenses/{$expense->id}");

        $response->assertOk()
            ->assertJsonFragment(['id' => $expense->id]);
    }

    public function test_user_cannot_view_others_expense(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();
        $expense = Expense::factory()->for($vehicle)->create();

        $response = $this->actingAs($user)
            ->getJson("/api/vehicles/{$vehicle->id}/expenses/{$expense->id}");

        $response->assertForbidden();
    }

    public function test_user_can_update_own_expense(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        $expense = Expense::factory()->for($vehicle)->create(['amount' => 50000.00]);

        $response = $this->actingAs($user)
            ->putJson("/api/vehicles/{$vehicle->id}/expenses/{$expense->id}", [
                'amount' => 75000.00,
            ]);

        $response->assertOk()
            ->assertJsonFragment(['amount' => 75000.00]);
    }

    public function test_user_cannot_update_others_expense(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();
        $expense = Expense::factory()->for($vehicle)->create();

        $response = $this->actingAs($user)
            ->putJson("/api/vehicles/{$vehicle->id}/expenses/{$expense->id}", [
                'amount' => 75000.00,
            ]);

        $response->assertForbidden();
    }

    public function test_user_can_delete_own_expense(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        $expense = Expense::factory()->for($vehicle)->create();

        $response = $this->actingAs($user)
            ->deleteJson("/api/vehicles/{$vehicle->id}/expenses/{$expense->id}");

        $response->assertNoContent();
        $this->assertSoftDeleted($expense);
    }

    public function test_user_cannot_delete_others_expense(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $vehicle = Vehicle::factory()->for($other)->create();
        $expense = Expense::factory()->for($vehicle)->create();

        $response = $this->actingAs($user)
            ->deleteJson("/api/vehicles/{$vehicle->id}/expenses/{$expense->id}");

        $response->assertForbidden();
        $this->assertNotSoftDeleted($expense);
    }
}
