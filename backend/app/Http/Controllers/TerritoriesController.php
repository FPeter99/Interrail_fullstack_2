<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreterritoriesRequest;
use App\Http\Requests\UpdateterritoriesRequest;
use App\Models\territories;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TerritoriesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = territories::query();

        if ($request->has('is_global')) {
            $isGlobal = filter_var($request->query('is_global'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isGlobal !== null) {
                $query->where('is_global', $isGlobal);
            }
        }

        if ($request->filled('price_category')) {
            $query->where('price_category', strtoupper((string) $request->query('price_category')));
        }

        $territories = $query->orderByDesc('is_global')->orderBy('name')->get();

        return response()->json($territories);
    }

    public function store(StoreterritoriesRequest $request): JsonResponse
    {
        $territory = territories::create($request->validated());

        return response()->json($territory, 201);
    }

    public function show(string $territory): JsonResponse
    {
        $model = territories::with(['passes.duration', 'passes.ageCategory'])
            ->when(is_numeric($territory), fn ($q) => $q->where('id', (int) $territory), fn ($q) => $q->where('slug', $territory))
            ->firstOrFail();

        return response()->json($model);
    }

    public function update(UpdateterritoriesRequest $request, territories $territory): JsonResponse
    {
        $territory->update($request->validated());

        return response()->json($territory->fresh());
    }

    public function destroy(territories $territory): JsonResponse
    {
        $territory->delete();

        return response()->json(null, 204);
    }
}