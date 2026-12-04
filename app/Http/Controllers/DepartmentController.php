<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('parent')->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $parentDepartments = Department::all();

        return view('departments.create', compact('parentDepartments'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        $department = Department::create($request->validated());

        return redirect()
            ->route('departments.show', $department)
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $children = $department->children()->get();

        return view('departments.show', compact('department', 'children'));
    }

    public function edit(Department $department)
    {
        $parentDepartments = Department::where('id', '!=', $department->id)->get();

        return view('departments.edit', compact('department', 'parentDepartments'));
    }

    public function update(StoreDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()
            ->route('departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
