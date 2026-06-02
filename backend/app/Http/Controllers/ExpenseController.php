<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request, Vehicle $vehicle)
    {
        $this->authorize('view', $vehicle);

        return ExpenseResource::collection(
            $vehicle->expenses()->orderBy('date', 'desc')->get()
        );
    }

    public function store(StoreExpenseRequest $request, Vehicle $vehicle)
    {
        $this->authorize('create', [Expense::class, $vehicle]);

        $expense = $vehicle->expenses()->create($request->validated());

        return new ExpenseResource($expense);
    }

    public function show(Request $request, Vehicle $vehicle, Expense $expense)
    {
        $this->authorize('view', $expense);

        return new ExpenseResource($expense);
    }

    public function update(UpdateExpenseRequest $request, Vehicle $vehicle, Expense $expense)
    {
        $this->authorize('update', $expense);

        $expense->update($request->validated());

        return new ExpenseResource($expense);
    }

    public function destroy(Request $request, Vehicle $vehicle, Expense $expense)
    {
        $this->authorize('delete', $expense);

        $expense->delete();

        return response()->json(null, 204);
    }
}
