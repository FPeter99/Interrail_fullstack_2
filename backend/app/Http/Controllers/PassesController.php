<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorepassesRequest;
use App\Http\Requests\UpdatepassesRequest;
use App\Models\passes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PassesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = passes::with(['territory', 'duration', 'ageCategory']);

        if ($request->filled('territory_id')) {
            $query->where('territory_id', (int) $request->query('territory_id'));
        }

        if ($request->filled('territory_slug')) {
            $slug = (string) $request->query('territory_slug');
            $query->whereHas('territory', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->has('is_global')) {
            $isGlobal = filter_var($request->query('is_global'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isGlobal !== null) {
                $query->whereHas('territory', fn ($q) => $q->where('is_global', $isGlobal));
            }
        }

        if ($request->filled('pass_type')) {
            $passType = (string) $request->query('pass_type');
            $query->whereHas('duration', fn ($q) => $q->where('pass_type', $passType));
        }

        if ($request->filled('age_category_id')) {
            $query->where('age_category_id', (int) $request->query('age_category_id'));
        }

        if ($request->filled('age_code')) {
            $ageCode = (string) $request->query('age_code');
            $query->whereHas('ageCategory', fn ($q) => $q->where('code', $ageCode));
        }

        if ($request->filled('travel_class')) {
            $query->where('travel_class', (string) $request->query('travel_class'));
        }

        $passes = $query->orderBy('price_eur')->get();

        return response()->json($passes);
    }

    public function store(StorepassesRequest $request): JsonResponse
    {
        $pass = passes::create($request->validated());
        $pass->load(['territory', 'duration', 'ageCategory']);

        return response()->json($pass, 201);
    }

    public function show(passes $pass): JsonResponse
    {
        $pass->load(['territory', 'duration', 'ageCategory']);

        return response()->json($pass);
    }

    public function update(UpdatepassesRequest $request, passes $pass): JsonResponse
    {
        $pass->update($request->validated());
        $pass->load(['territory', 'duration', 'ageCategory']);

        return response()->json($pass);
    }

    public function destroy(passes $pass): JsonResponse
    {
        $pass->delete();

        return response()->json(null, 204);
    }
}