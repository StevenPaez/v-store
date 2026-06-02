<?php

namespace App\Policies;

use App\Models\SparePart;
use App\Models\User;
use App\Models\Vehicle;

class SparePartPolicy
{
    public function view(User $user, SparePart $sparePart): bool
    {
        return $sparePart->vehicle->user_id === $user->id;
    }

    public function create(User $user, Vehicle $vehicle): bool
    {
        return $vehicle->user_id === $user->id;
    }

    public function update(User $user, SparePart $sparePart): bool
    {
        return $sparePart->vehicle->user_id === $user->id;
    }

    public function delete(User $user, SparePart $sparePart): bool
    {
        return $sparePart->vehicle->user_id === $user->id;
    }
}
