<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storeage_categoriesRequest;
use App\Http\Requests\Updateage_categoriesRequest;
use App\Models\age_categories;
use Illuminate\Http\JsonResponse;

class AgeCategoriesController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(age_categories::orderBy('id')->get());
    }

    public function store(Storeage_categoriesRequest $request): JsonResponse
    {
        $category = age_categories::create($request->validated());

        return response()->json($category, 201);
    }

    public function show(age_categories $ageCategory): JsonResponse
    {
        $ageCategory->load(['passes.territory', 'passes.duration']);

        return response()->json($ageCategory);
    }

    public function update(Updateage_categoriesRequest $request, age_categories $ageCategory): JsonResponse
    {
        $ageCategory->update($request->validated());

        return response()->json($ageCategory->fresh());
    }

    public function destroy(age_categories $ageCategory): JsonResponse
    {
        $ageCategory->delete();

        return response()->json(null, 204);
    }
}