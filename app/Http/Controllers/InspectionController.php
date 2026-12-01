<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InspectionController extends Controller
{
    // Display all inspections belonging to the authenticated user.
    public function index()
    {
        $inspections = auth()->user()
            ->muralInspections()
            ->latest('inspection_date')
            ->paginate(10);

        return view('inspections.index', compact('inspections'));
    }

    // Display the inspection creation form.
    public function create()
    {
        return view('inspections.create');
    }

    // Save a new inspection record.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mural_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mural_inspections', 'mural_code')
                    ->where(fn($query) => $query->where(
                        'inspection_date',
                        $request->input('inspection_date')
                    )),
            ],
            'mural_name' => ['required', 'string', 'max:255'],
            'site_type' => [
                'required',
                Rule::in([
                    'Park',
                    'School',
                    'Public Market',
                    'Community Center',
                ]),
            ],
            'inspection_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'condition' => [
                'required',
                Rule::in([
                    'Good',
                    'Faded',
                    'Peeling',
                    'Damaged',
                ]),
            ],
            'affected_area_percent' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'inspection_notes' => ['required', 'string'],
        ]);

        // Calculate follow-up priority on the server.
        $priority = $this->calculatePriority(
            $validated['condition'],
            $validated['affected_area_percent']
        );

        // Assign the authenticated administrator automatically.
        auth()->user()->muralInspections()->create([
            ...$validated,
            'follow_up_priority' => $priority,
        ]);

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Inspection created successfully.');
    }

    // Display a specific inspection.
    public function show(MuralInspection $inspection)
    {
        abort_unless($inspection->user_id === auth()->id(), 404);

        return view('inspections.show', compact('inspection'));
    }

    // Display the inspection editing form.
    public function edit(MuralInspection $inspection)
    {
        abort_unless($inspection->user_id === auth()->id(), 404);

        return view('inspections.edit', compact('inspection'));
    }

    // Update an existing inspection.
    public function update(Request $request, MuralInspection $inspection)
    {
        abort_unless($inspection->user_id === auth()->id(), 404);

        $validated = $request->validate([
            'mural_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mural_inspections', 'mural_code')
                    ->where(fn($query) => $query->where(
                        'inspection_date',
                        $request->input('inspection_date')
                    ))
                    ->ignore($inspection->id),
            ],
            'mural_name' => ['required', 'string', 'max:255'],
            'site_type' => [
                'required',
                Rule::in([
                    'Park',
                    'School',
                    'Public Market',
                    'Community Center',
                ]),
            ],
            'inspection_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'condition' => [
                'required',
                Rule::in([
                    'Good',
                    'Faded',
                    'Peeling',
                    'Damaged',
                ]),
            ],
            'affected_area_percent' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'inspection_notes' => ['required', 'string'],
        ]);

        // Recalculate priority whenever an inspection is updated.
        $validated['follow_up_priority'] = $this->calculatePriority(
            $validated['condition'],
            $validated['affected_area_percent']
        );

        $inspection->update($validated);

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Inspection updated successfully.');
    }

    // Delete only the selected inspection record.
    public function destroy(MuralInspection $inspection)
    {
        abort_unless($inspection->user_id === auth()->id(), 404);

        $inspection->delete();

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Inspection deleted successfully.');
    }

    // Apply the instructor's follow-up priority rules.
    private function calculatePriority(
        string $condition,
        int $affectedArea
    ): string {
        // Urgent takes precedence over all other priorities.
        if ($condition === 'Damaged' || $affectedArea >= 50) {
            return 'Urgent';
        }

        if ($condition === 'Peeling' || $affectedArea >= 20) {
            return 'Scheduled';
        }

        return 'Routine';
    }
}
