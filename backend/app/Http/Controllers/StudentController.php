<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function login(Request $req){
        $user = Student::where('email', $req->email)->first();
        if(!$user || !Hash::check($req->password, $user->password)){
            return response()->json(['message'=>'invalid credentials'],401);
        }
        return response()->json([
            'token'=>$user->createToken('student-token')->plainTextToken,
            'user'=>$user,
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Student::all();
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
        $student = Student::create($data);
        return response()->json($student,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return $student;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $data = $request->only(['name','email','additional_info','password']);
        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $student->fill($data);
        $student->save();
        return response()->json($student);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(null,204);
    }
}
