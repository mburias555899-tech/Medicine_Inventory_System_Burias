<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MedicineExport;


class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::query();

        if ($request->filled('category')) {
            $query->where(
                'category',
                $request->category
            );
        }

        if ($request->filled('availability')) {
            $query->where(
                'availability',
                $request->availability
            );
        }

        $medicines = $query->get();

        return view(
            'report',
            compact('medicines')
        );
    }

    public function exportPDF()
    {
        $medicines = Medicine::all();

        $pdf = Pdf::loadView(
            'report_pdf',
            compact('medicines')
        );

        return $pdf->download(
            'medicine-report.pdf'
        );
    }

    public function exportExcel()
    {
        return Excel::download(
            new MedicineExport,
            'medicine-report.xlsx'
        );
    }
}