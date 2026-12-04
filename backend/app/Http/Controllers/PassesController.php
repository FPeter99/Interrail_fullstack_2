<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorepassesRequest;
use App\Http\Requests\UpdatepassesRequest;
use App\Models\passes;

class PassesController extends Controller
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
    public function store(StorepassesRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(passes $passes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatepassesRequest $request, passes $passes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(passes $passes)
    {
        //
    }
}
