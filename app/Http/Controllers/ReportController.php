<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Display the report using the selected filters.
    public function index(Request $request)
    {
        $inspections = $this->filteredInspections($request)
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', compact('inspections'));
    }

    // Generate a PDF containing the currently filtered records.
    public function pdf(Request $request)
    {
        $inspections = $this->filteredInspections($request)->get();

        $pdf = Pdf::loadView('reports.pdf', compact('inspections'));

        return $pdf->download('mural-inspection-report.pdf');
    }

    // Generate a CSV containing the currently filtered records.
    public function csv(Request $request)
    {
        $inspections = $this->filteredInspections($request)->get();

        return response()->streamDownload(function () use ($inspections) {
            $file = fopen('php://output', 'w');

            // CSV column headings.
            fputcsv($file, [
                'Mural Code',
                'Mural Name',
                'Site Type',
                'Inspection Date',
                'Condition',
                'Affected Area (%)',
                'Follow-up Priority',
            ]);

            // Write each matching inspection.
            foreach ($inspections as $inspection) {
                fputcsv($file, [
                    $inspection->mural_code,
                    $inspection->mural_name,
                    $inspection->site_type,
                    $inspection->inspection_date->format('Y-m-d'),
                    $inspection->condition,
                    $inspection->affected_area_percent,
                    $inspection->follow_up_priority,
                ]);
            }

            fclose($file);
        }, 'mural-inspection-report.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    // Shared filtering logic for the report page and both exports.
    private function filteredInspections(Request $request): HasMany
    {
        // Only retrieve inspections belonging to the authenticated administrator.
        $query = auth()->user()->muralInspections();

        // Filter by selected site type.
        $query->when($request->filled('site_type'), function ($query) use ($request) {
            $query->where('site_type', $request->input('site_type'));
        });

        // Filter by selected follow-up priority.
        $query->when($request->filled('priority'), function ($query) use ($request) {
            $query->where(
                'follow_up_priority',
                $request->input('priority')
            );
        });

        // Filter by the exact mural code.
        $query->when($request->filled('mural_code'), function ($query) use ($request) {
            $query->where('mural_code', $request->input('mural_code'));
        });

        // Always display the newest inspection dates first.
        return $query->orderByDesc('inspection_date');
    }
}
