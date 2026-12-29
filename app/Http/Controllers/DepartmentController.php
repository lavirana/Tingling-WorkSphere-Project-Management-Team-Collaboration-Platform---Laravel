<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Support\Facades\Validator;



class DepartmentController extends Controller
{

//Get all departments
    public function index()
    {
        $departments = Department::all();
        return response()->json($departments);
    }

    //Create Department
    public function storeDepartment(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'is_active' => 'required|string|max:255',
        ]);
        $department = Department::create($request->all());
        return response()->json([
            'message' => 'Department created successfully',
            'department' => $department,
        ], 201);
    }

    //Get Single Department
    public function showDepartment($id)
    {
        $department = Department::findOrFail($id);
        return response()->json($department);
    }

    //Update Department
    public function updateDepartment(Request $request, $id)
    {
       $department = Department::findOrFail($id);

       $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:255',
        'is_active' => 'required|string|max:255',
       ]);

       $department->update($validated);
       return response()->json([
        'message' => 'Department updated successfully',
        'department' => $department,
       ], 200);

    }


    //Delete Department
    public function deleteDepartment($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return response()->json([
            'message' => 'Department deleted successfully',
        ], 200);
    }

}
