<?php

namespace App\Http\Controllers;

use App\Models\CrudImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CrudImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CrudImage::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only(['title','description','qty','qlty']);
        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');
            $data['image_url'] = $path;
        }
        $item = CrudImage::create($data);
        $item->image_url = $item->image_url ? Storage::url($item->image_url) : null;
        return response()->json($item,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(CrudImage $crudImage)
    {
        return $crudImage;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CrudImage $crudImage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CrudImage $crudImage)
    {
        $data = $request->only(['title','description','qty','qlty']);
        if($request->hasFile('image')){
            if($crudImage->image_url){
                Storage::disk('public')->delete($crudImage->image_url);
            }
            $path = $request->file('image')->store('images','public');
            $data['image_url'] = $path;
        }
        $crudImage->fill($data);
        $crudImage->save();
        $crudImage->image_url = $crudImage->image_url ? Storage::url($crudImage->image_url) : null;
        return response()->json($crudImage);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CrudImage $crudImage)
    {
        if($crudImage->image_url){
            Storage::disk('public')->delete($crudImage->image_url);
        }
        $crudImage->delete();
        return response()->json(null,204);
    }
}
