<?php

namespace App\Http\Controllers;

use App\Models\PlainCrud;
use Illuminate\Http\Request;

class PlainCrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PlainCrud::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only(['title','description','qty','qlty']);
        $item = PlainCrud::create($data);
        return response()->json($item,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(PlainCrud $plainCrud)
    {
        return $plainCrud;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlainCrud $plainCrud)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PlainCrud $plainCrud)
    {
        $data = $request->only(['title','description','qty','qlty']);
        $plainCrud->fill($data);
        $plainCrud->save();
        return response()->json($plainCrud);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlainCrud $plainCrud)
    {
        $plainCrud->delete();
        return response()->json(null,204);
    }
}
