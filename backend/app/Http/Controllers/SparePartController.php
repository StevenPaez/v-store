<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSparePartRequest;
use App\Http\Requests\UpdateSparePartRequest;
use App\Http\Resources\SparePartResource;
use App\Models\SparePart;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class SparePartController extends Controller
{
    public function index(Request $request, Vehicle $vehicle)
    {
        $this->authorize('view', $vehicle);

        return SparePartResource::collection(
            $vehicle->spareParts()->orderBy('purchase_date', 'desc')->get()
        );
    }

    public function store(StoreSparePartRequest $request, Vehicle $vehicle)
    {
        $this->authorize('create', [SparePart::class, $vehicle]);

        $sparePart = $vehicle->spareParts()->create($request->validated());

        return new SparePartResource($sparePart);
    }

    public function show(Request $request, Vehicle $vehicle, SparePart $sparePart)
    {
        $this->authorize('view', $sparePart);

        return new SparePartResource($sparePart);
    }

    public function update(UpdateSparePartRequest $request, Vehicle $vehicle, SparePart $sparePart)
    {
        $this->authorize('update', $sparePart);

        $sparePart->update($request->validated());

        return new SparePartResource($sparePart);
    }

    public function destroy(Request $request, Vehicle $vehicle, SparePart $sparePart)
    {
        $this->authorize('delete', $sparePart);

        $sparePart->delete();

        return response()->json(null, 204);
    }
}
