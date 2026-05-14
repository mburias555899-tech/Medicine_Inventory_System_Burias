<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;

class MedicineController extends Controller
{
    /**
     * Display medicines page
     */
    public function index()
    {
        $medicines = Medicine::all();

        return view('medicine', compact('medicines'));
    }

    /**
     * Store new medicine
     */
    public function store(Request $request)
    {
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer',
            'expiration_date' => 'required|date',
            'price' => 'required|numeric',
        ]);

        // Automatic expiration status
        $status = $request->expiration_date < now()->toDateString()
            ? 'Expired'
            : 'Not Expired';

        Medicine::create([
            'medicine_name' => $request->medicine_name,
            'generic_name' => $request->generic_name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'expiration_date' => $request->expiration_date,
            'price' => $request->price,
            'expiration_status' => $status
        ]);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine added successfully.');
    }

    /**
     * Update medicine
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer',
            'expiration_date' => 'required|date',
            'price' => 'required|numeric',
        ]);

        // Automatic expiration status
        $status = $request->expiration_date < now()->toDateString()
            ? 'Expired'
            : 'Not Expired';

        $medicine = Medicine::findOrFail($id);

        $medicine->update([
            'medicine_name' => $request->medicine_name,
            'generic_name' => $request->generic_name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'expiration_date' => $request->expiration_date,
            'price' => $request->price,
            'status' => $status
        ]);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine updated successfully.');
    }

    /**
     * Delete medicine
     */
    public function destroy(string $id)
    {
        $medicine = Medicine::findOrFail($id);

        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deleted successfully.');
    }
}