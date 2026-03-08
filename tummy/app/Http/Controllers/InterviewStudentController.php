<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Staff;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class InterviewStudentController extends Controller
{
    public function index()
    {
        $courses = Course::orderBy('name')->get(['id', 'name']);
        $staffList = Staff::orderBy('name')->get(['id', 'name']);

        return view('interview.demo', compact('courses', 'staffList'));
    }

    public function action(Request $request)
    {
        $action = (string) $request->input('action', '');

        if ($action === 'list') {
            $students = Student::with(['course:id,name', 'staff:id,name'])
                ->latest()
                ->get()
                ->map(function (Student $student) {
                    return [
                        'id' => $student->id,
                        'name' => $student->name,
                        'email' => $student->email,
                        'phone' => $student->phone,
                        'address' => $student->address,
                        'dob' => $student->dob,
                        'course_id' => $student->course_id,
                        'staff_id' => $student->staff_id,
                        'course_name' => optional($student->course)->name,
                        'staff_name' => optional($student->staff)->name,
                    ];
                });

            return response()->json(['students' => $students]);
        }

        if ($action === 'get') {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:students,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $student = Student::findOrFail($request->id);

            return response()->json(['student' => $student]);
        }

        if ($action === 'save') {
            $id = $request->input('id');

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::unique('students', 'email')->ignore($id)],
                'phone' => 'required|digits:10',
                'address' => 'required|string|max:500',
                'dob' => 'required|date|before:today',
                'course_id' => 'required|exists:courses,id',
                'staff_id' => 'required|exists:staff,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $data = $request->only([
                'name',
                'email',
                'phone',
                'address',
                'dob',
                'course_id',
                'staff_id',
            ]);

            if ($id) {
                $student = Student::findOrFail($id);
                $student->update($data);

                return response()->json(['message' => 'Student updated']);
            }

            Student::create($data);

            return response()->json(['message' => 'Student created']);
        }

        if ($action === 'delete') {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:students,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            Student::where('id', $request->id)->delete();

            return response()->json(['message' => 'Student deleted']);
        }

        return response()->json(['message' => 'Invalid action'], 422);
    }
}
