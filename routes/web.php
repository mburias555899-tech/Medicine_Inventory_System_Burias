<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ReportController;
use App\Models\Medicine;

Route::get('/', function () {return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {

   
    Route::get('/profile',[ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('medicines',MedicineController::class);

    Route::get('/reports',[ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf',[ReportController::class, 'exportPDF'])->name('reports.pdf');
    Route::get('/reports/excel',[ReportController::class, 'exportExcel'])->name('reports.excel');


    Route::get('/export-medicines', function () {
    $medicines = Medicine::all();
    $filename = "medicines.csv";
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=$filename",
    ];
    $callback = function () use ($medicines) {
        $file = fopen('php://output', 'w');
        // Header row
        fputcsv($file, ['ID', 'Name', 'Generic Name', 'Category', 'Quantity', 'Expiration Date', 'Price', 'Expiration Status']);
        // Data rows
        foreach ($medicines as $medicine) {
            fputcsv($file, [
                $medicine->id,
                $medicine->medicine_name,
                $medicine->generic_name,
                $medicine->category,
                $medicine->quantity,
                $medicine->expiration_date,
                $medicine->price,
                $medicine->expiration_status
            ]);
        }
        fclose($file);
    };
    return response()->stream($callback, 200, $headers);
});

});

require __DIR__.'/auth.php';