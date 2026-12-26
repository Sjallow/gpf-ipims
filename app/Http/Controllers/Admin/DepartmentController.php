<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display all departments.
     */
    public function index(): View
    {
        $departments = Department::with(['creator', 'updater', 'children.creator', 'children.updater'])
            ->whereNull('parent_id')
            ->latest()
            ->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show the department creation form.
     */
    public function create(): View
    {
        $departments = Department::query()->whereNull('parent_id')->orderBy('name')->get();

        return view('admin.departments.create', compact('departments'));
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
            'parent_id' => ['nullable', 'integer', 'exists:departments,id'],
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
        $departments = Department::query()
            ->whereNull('parent_id')
            ->where('id', '!=', $department->id)
            ->orderBy('name')
            ->get();

        return view('admin.departments.edit', compact('department', 'departments'));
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
            'parent_id' => ['nullable', 'integer', 'exists:departments,id'],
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

    public function destroy(Department $department): RedirectResponse
    {
        abort_unless(auth()->user()?->hasRole('superadmin'), 403);

        $department->children()->update(['parent_id' => null]);
        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
