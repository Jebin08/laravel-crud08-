<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:255|unique:courses,name',
            'duration' => 'required|string|max:100',
            'fee' => 'required|numeric|min:100',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $course = Course::create($request->only('name', 'duration', 'fee', 'description'));
        return response()->json(['message' => 'Course added', 'course' => $course]);
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return response()->json(['course' => $course]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:255|unique:courses,name,' . $id,
            'duration' => 'required|string|max:100',
            'fee' => 'required|numeric|min:100',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $course = Course::findOrFail($id);
        $course->update($request->only('name', 'duration', 'fee', 'description'));
        return response()->json(['message' => 'Course updated', 'course' => $course]);
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        if ($course->students()->count() > 0) {
            return response()->json(['message' => 'Cannot delete. Students are enrolled.'], 422);
        }

        $course->delete();
        return response()->json(['message' => 'Course deleted']);
    }
}
