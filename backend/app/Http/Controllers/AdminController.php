<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class AdminController extends Controller
{
    public function login(Request $req){
        $user = Admin::where('email', $req->email)->first();
        if(!$user || !Hash::check($req->password, $user->password)){
            return response()->json(['message'=>'invalid credentials'],401);
        }
        return response()->json([
            'token'=>$user->createToken('admin-token')->plainTextToken,
            'user'=>$user,
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Admin::all();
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
        $data = $request->only(['name','email','additional_info','password']);
        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        }
        $admin = Admin::create($data);
        return response()->json($admin,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        return $admin;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        $data = $request->only(['name','email','additional_info','password']);
        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $admin->fill($data);
        $admin->save();
        return response()->json($admin);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        $admin->delete();
        return response()->json(null,204);
    }
}
