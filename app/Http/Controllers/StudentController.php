<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $query = Student::query();

        if (request()->filled('name')) {
            $query->where('name', 'like', '%' . request('name') . '%');
        }

        $students = $query->latest()->paginate(10, ['*'], 'page', request('page', 1));

        return StudentResource::collection($students);
    }

    public function store(Request $request)
    {
        //TODO : add request class and try/catch block
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:50',
            'age' => 'nullable|integer|min:18|max:80',
            'is_active' => 'boolean',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'data' => new StudentResource($student),
        ], 201);
    }


    public function show(Student $student)
    {
        return new StudentResource($student);
    }


    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:50',
            'age' => 'nullable|integer|min:18|max:80',
            'is_active' => 'boolean',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => new StudentResource($student),
        ]);
    }


    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully',
        ], 200);
    }


    public function deposit(Request $request, Student $student){

        $validated = $request->validate([
            'lessons_balance' => 'required|integer|min:1',
        ]);

        $student->lessons_balance += $validated['lessons_balance'];
        $student->save();

        return response()->json([
            'message' => 'Lessons balance updated successfully',
            'data' => new StudentResource($student),
        ]);
    }
}
