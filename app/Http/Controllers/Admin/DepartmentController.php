<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display all departments.
     */
    public function index(): View
    {
        $departments = Department::with(['creator', 'updater'])
            ->latest()
            ->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show the department creation form.
     */
    public function create(): View
    {
        return view('admin.departments.create');
    }

    /**
     * Store a new department.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
            'code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'active';
        $validated['created_by'] = $request->user()->id;

        Department::create($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department registered successfully.');
    }

    /**
     * Show a department.
     */
    public function show(Department $department): View
    {
        return view('admin.departments.show', compact('department'));
    }

    /**
     * Show the department editing form.
     */
    public function edit(Department $department): View
    {
        return view('admin.departments.edit', compact('department'));
    }

    /**
     * Update department details.
     */
    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments', 'name')->ignore($department->id),
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('departments', 'code')->ignore($department->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['updated_by'] = $request->user()->id;

        $department->update($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Activate or deactivate a department.
     */
    public function toggleStatus(Department $department): RedirectResponse
    {
        $department->update([
            'status' => $department->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department status updated successfully.');
    }
}
