<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storeage_categoriesRequest;
use App\Http\Requests\Updateage_categoriesRequest;
use App\Models\age_categories;

class AgeCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Storeage_categoriesRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(age_categories $age_categories)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updateage_categoriesRequest $request, age_categories $age_categories)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(age_categories $age_categories)
    {
        //
    }
}
