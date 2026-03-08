<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StaffController extends Controller
{
    public function index()
    {
        $staffList = Staff::latest()->get();
        return view('admin.staff.index', compact('staffList'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required|digits:10',
            'subject' => 'required|string|max:255',
            'salary' => 'required|numeric|min:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $staff = Staff::create($request->only('name', 'email', 'phone', 'subject', 'salary'));
        return response()->json(['message' => 'Staff added', 'staff' => $staff]);
    }

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return response()->json(['staff' => $staff]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $id,
            'phone' => 'required|digits:10',
            'subject' => 'required|string|max:255',
            'salary' => 'required|numeric|min:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $staff = Staff::findOrFail($id);
        $staff->update($request->only('name', 'email', 'phone', 'subject', 'salary'));
        return response()->json(['message' => 'Staff updated', 'staff' => $staff]);
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        if ($staff->students()->count() > 0) {
            return response()->json(['message' => 'Cannot delete. Staff is assigned to students.'], 422);
        }

        $staff->delete();
        return response()->json(['message' => 'Staff deleted']);
    }
}
