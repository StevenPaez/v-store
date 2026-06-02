<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;
use App\Models\Vehicle;

class ExpensePolicy
{
    public function view(User $user, Expense $expense): bool
    {
        return $expense->vehicle->user_id === $user->id;
    }

    public function create(User $user, Vehicle $vehicle): bool
    {
        return $vehicle->user_id === $user->id;
    }

    public function update(User $user, Expense $expense): bool
    {
        return $expense->vehicle->user_id === $user->id;
    }

    public function delete(User $user, Expense $expense): bool
    {
        return $expense->vehicle->user_id === $user->id;
    }
}
