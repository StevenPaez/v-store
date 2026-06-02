<?php

namespace Tests\Feature\Http;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_creation_logs_activity(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/vehicles', [
            'brand' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2020,
            'color' => 'Red',
            'license_plate' => 'ABC123',
        ]);

        $this->assertDatabaseHas('activity_log', [
            'event' => 'created',
            'subject_type' => Vehicle::class,
            'causer_id' => $user->id,
            'description' => 'created',
        ]);
    }

    public function test_vehicle_update_logs_only_dirty_attributes(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $this->actingAs($user)->putJson("/api/vehicles/{$vehicle->id}", [
            'color' => 'Blue',
        ]);

        $log = Activity::where('subject_type', Vehicle::class)
            ->where('event', 'updated')
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($user->id, $log->causer_id);

        $properties = $log->properties->toArray();
        $this->assertArrayHasKey('old', $properties);
        $this->assertArrayHasKey('attributes', $properties);
        $this->assertEquals('Blue', $properties['attributes']['color']);
    }

    public function test_vehicle_deletion_logs_activity(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $this->actingAs($user)->deleteJson("/api/vehicles/{$vehicle->id}");

        $this->assertDatabaseHas('activity_log', [
            'event' => 'deleted',
            'subject_type' => Vehicle::class,
            'subject_id' => $vehicle->id,
            'causer_id' => $user->id,
        ]);
    }

    public function test_expense_creation_logs_activity(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $this->actingAs($user)->postJson("/api/vehicles/{$vehicle->id}/expenses", [
            'type' => 'gasolina',
            'amount' => 150000.00,
            'date' => '2026-01-15',
        ]);

        $this->assertDatabaseHas('activity_log', [
            'event' => 'created',
            'subject_type' => Expense::class,
            'causer_id' => $user->id,
        ]);
    }

    public function test_password_is_not_logged_in_activity(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $this->actingAs($user)->putJson("/api/vehicles/{$vehicle->id}", [
            'color' => 'Blue',
        ]);

        $logs = Activity::where('subject_type', Vehicle::class)
            ->where('event', 'updated')
            ->get();

        foreach ($logs as $log) {
            $properties = $log->properties->toArray();
            $flat = json_encode($properties);
            $this->assertStringNotContainsString('password', $flat);
        }
    }

    public function test_activity_log_has_correct_causer_type(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();

        $this->actingAs($user)->putJson("/api/vehicles/{$vehicle->id}", [
            'color' => 'Green',
        ]);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Vehicle::class,
            'subject_id' => $vehicle->id,
            'causer_type' => User::class,
            'causer_id' => $user->id,
        ]);
    }
}
