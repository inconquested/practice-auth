<?php

namespace App\Http\Controllers;

use App\Models\CrudTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrudTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(CrudTransaction::with('children')->get());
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
        $children = $request->input('children', []);
        $item = DB::transaction(function() use ($data,$children){
            $main = CrudTransaction::create($data);
            if(is_array($children) && count($children)){
                $main->children()->createMany($children);
            }
            return $main->load('children');
        });
        return response()->json($item,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(CrudTransaction $crudTransaction)
    {
        return response()->json($crudTransaction->load('children'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CrudTransaction $crudTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CrudTransaction $crudTransaction)
    {
        $data = $request->only(['title','description','qty','qlty']);
        $children = $request->input('children', null);
        $item = DB::transaction(function() use ($crudTransaction,$data,$children){
            $crudTransaction->fill($data);
            $crudTransaction->save();
            if(is_array($children)){
                $crudTransaction->children()->delete();
                if(count($children)){
                    $crudTransaction->children()->createMany($children);
                }
            }
            return $crudTransaction->load('children');
        });
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CrudTransaction $crudTransaction)
    {
        DB::transaction(function() use ($crudTransaction){
            $crudTransaction->children()->delete();
            $crudTransaction->delete();
        });
        return response()->json(null,204);
    }
}
