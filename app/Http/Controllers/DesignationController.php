<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesignationController extends Controller
{
    public function index(): View
    {
        $designations = Designation::query()
            ->with('department')
            ->withCount('employees')
            ->orderBy('name')
            ->paginate(10);

        return view('designations.index', compact('designations'));
    }

    public function create(): View
    {
        return view('designations.create', [
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $designation = Designation::create(
            $this->validatedDesignationData($request)
        );

        return redirect()
            ->route('designations.show', $designation)
            ->with('success', 'Designation created successfully.');
    }

    public function show(Designation $designation): View
    {
        $designation->load('department', 'employees');

        return view('designations.show', compact('designation'));
    }

    public function edit(Designation $designation): View
    {
        return view('designations.edit', [
            'designation' => $designation,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(
        Request $request,
        Designation $designation
    ): RedirectResponse {
        $designation->update(
            $this->validatedDesignationData($request, $designation)
        );

        return redirect()
            ->route('designations.show', $designation)
            ->with('success', 'Designation updated successfully.');
    }

    public function destroy(Designation $designation): RedirectResponse
    {
        if ($designation->employees()->withTrashed()->exists()) {
            return back()->with(
                'error',
                'Designation cannot be deleted because employees are linked to it.'
            );
        }

        $designation->delete();

        return redirect()
            ->route('designations.index')
            ->with('success', 'Designation deleted successfully.');
    }

    private function validatedDesignationData(
        Request $request,
        ?Designation $designation = null
    ): array {
        $nameRule = Rule::unique('designations', 'name')
            ->where(
                fn (Builder $query) => $query->where(
                    'department_id',
                    $request->input('department_id')
                )
            );

        $codeRule = Rule::unique('designations', 'code');

        if ($designation !== null) {
            $nameRule->ignore($designation->id);
            $codeRule->ignore($designation->id);
        }

        return $request->validate([
            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                $nameRule,
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                $codeRule,
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);
    }
}
