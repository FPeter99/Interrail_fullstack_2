<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storepass_durationsRequest;
use App\Http\Requests\Updatepass_durationsRequest;
use App\Models\pass_durations;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PassDurationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = pass_durations::query();

        if ($request->filled('pass_type')) {
            $query->where('pass_type', $request->query('pass_type'));
        }

        $durations = $query
            ->orderBy('pass_type')
            ->orderBy('validity_period_days')
            ->orderBy('travel_days')
            ->get();

        return response()->json($durations);
    }

    public function store(Storepass_durationsRequest $request): JsonResponse
    {
        $duration = pass_durations::create($request->validated());

        return response()->json($duration, 201);
    }

    public function show(pass_durations $passDuration): JsonResponse
    {
        $passDuration->load(['passes.territory', 'passes.ageCategory']);

        return response()->json($passDuration);
    }

    public function update(Updatepass_durationsRequest $request, pass_durations $passDuration): JsonResponse
    {
        $passDuration->update($request->validated());

        return response()->json($passDuration->fresh());
    }

    public function destroy(pass_durations $passDuration): JsonResponse
    {
        $passDuration->delete();

        return response()->json(null, 204);
    }
}