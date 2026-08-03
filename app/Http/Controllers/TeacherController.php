<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherRequest;
use App\Http\Resources\TeacherResource;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * GET /api/teachers
     */
    public function index()
    {

        $query = Teacher::query();

        if (request()->filled('name')) {
            $query->where('name', 'like', '%' . request('name') . '%');
        }


        $teachers = $query->with('languages')->latest()->paginate(2, ['*'], 'page', request('page', 1));

        return TeacherResource::collection($teachers);
    }

    /**
     * POST /api/teachers
     */
    public function store(TeacherRequest $request)
    {

        $validated = $request->validated();

        $teacher = Teacher::create($validated);

        if (!empty($validated['language_ids'])) {
            $teacher->languages()->sync($validated['language_ids']);
        }

        $teacher->load('languages');

        return response()->json([
            'message' => 'Teacher created successfully',
            'data' => new TeacherResource($teacher)
        ], 201);
    }

    /**
     * GET /api/teachers/{teacher}
     */
    public function show(Teacher $teacher)
    {
        $teacher->load('languages');

        return new TeacherResource($teacher);
    }

    /**
     * PUT/PATCH /api/teachers/{teacher}
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'nullable|string|max:50',
            'age' => 'nullable|integer|min:18|max:100',
            'is_active' => 'boolean',
            'language_ids' => 'nullable|array',
            'language_ids.*' => 'exists:languages,id',
        ]);

        $teacher->update($validated);
        $teacher->languages()->sync($request->input('language_ids', []));
        $teacher->load('languages');

        return response()->json([
            'message' => 'Teacher updated successfully',
            'data' => new TeacherResource($teacher)
        ]);
    }

    /**
     * DELETE /api/teachers/{teacher}
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->languages()->detach();
        $teacher->delete();

        return response()->json([
            'message' => 'Teacher deleted successfully'
        ], 200);
    }
}
