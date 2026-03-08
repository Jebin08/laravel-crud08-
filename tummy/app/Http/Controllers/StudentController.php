<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Staff;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['course', 'staff'])->latest()->get();
        $courses = Course::orderBy('name')->get();
        $staffList = Staff::orderBy('name')->get();

        return view('admin.students.index', compact('students', 'courses', 'staffList'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|digits:10',
            'address' => 'required|string|max:500',
            'dob' => 'required|date|before:today',
            'course_id' => 'required|exists:courses,id',
            'staff_id' => 'required|exists:staff,id',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(
            'name',
            'email',
            'phone',
            'address',
            'dob',
            'course_id',
            'staff_id'
        );

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student = Student::create($data);

        return response()->json(['message' => 'Student added', 'student' => $student]);
    }

    public function edit($id)
    {
        $student = Student::with(['course', 'staff'])->findOrFail($id);
        return response()->json(['student' => $student]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'phone' => 'required|digits:10',
            'address' => 'required|string|max:500',
            'dob' => 'required|date|before:today',
            'course_id' => 'required|exists:courses,id',
            'staff_id' => 'required|exists:staff,id',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student = Student::findOrFail($id);
        $data = $request->only(
            'name',
            'email',
            'phone',
            'address',
            'dob',
            'course_id',
            'staff_id'
        );

        if ($request->hasFile('photo')) {
            if (!empty($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($data);

        return response()->json(['message' => 'Student updated', 'student' => $student]);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        if (!empty($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete();
        return response()->json(['message' => 'Student deleted']);
    }
}
