<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Car;
use App\Models\Purchase;
use App\Models\TrimLevel;
use App\Models\User;

class PurchaseController extends Controller
{
    public function index()
    {
        $data = [
            'productions' => Production::all(),
            'purchases' => Purchase::all(),
            'trimLevels' => TrimLevel::all(),
            'cars' => Car::all(),
            'dealers' => User::where('role', 'Dealer')->get(),
        ];
        
        return view('purchase.index', $data);
    }

    public function store(Request $request)
{
    // dd($request->all());
    // Validate the incoming request
    $validatedData = $request->validate([
        'car_model' => 'required|string|max:255',
        'interior_color' => 'required|exists:productions,id',
        'reference_number' => 'required|string',
        'purchase_invoice_number' => 'required|string',
        'purchase_invoice_date' => 'required|date',
        'paid' => 'required|string',
        'status' => 'required|string',
        'dealers' => 'nullable|exists:users,id',
        'deference' => 'required|string',
        'trimLevels' => 'required|exists:trim_levels,id',
        'car_id' => 'required|exists:cars,id', // Validate cars field
    ]);

    // If validation fails, return with errors and set a session variable
    if ($errors = $request->session()->get('errors')) {
        return redirect()->back()->withErrors($errors)->with('openModal', true);
    }

    // Store data in the database
    Purchase::create([
        'car_model' => $validatedData['car_model'],
        'interior_color' => $validatedData['interior_color'],
        'reference_number' => $validatedData['reference_number'],
        'purchase_invoice_number' => $validatedData['purchase_invoice_number'],
        'purchase_invoice_date' => date('Y-m-d', strtotime($validatedData['purchase_invoice_date'])),
        'paid' => $validatedData['paid'],
        'status' => $validatedData['status'],
        'dealers' => $validatedData['dealers'] ?? null,
        'deference' => $validatedData['deference'],
        'trim_level_id' => $validatedData['trimLevels'],
        'car_id' => $validatedData['car_id'], // Store cars value
    ]);

    return redirect()->route('purchase.index')->with('success', 'Purchase created successfully');
}

public function update(Request $request, $id)
{

   // Validate the request
    $validatedData = $request->validate([
        'car_model' => 'required|string|max:255',
        'interior_color' => 'required|exists:productions,id',
        'reference_number' => 'required|string',
        'purchase_invoice_number' => 'required|string',
        'purchase_invoice_date' => 'required|date',
        'paid' => 'required|string',
        'status' => 'required|string',
        'dealers' => 'nullable|exists:users,id',
        'deference' => 'required|string',
        'trimLevels' => 'required|exists:trim_levels,id',
        'car_id' => 'required|exists:cars,id', // Validate cars field
    ]);

    // Find the purchase record by ID
    $purchase = Purchase::findOrFail($id);

    // Update the purchase record
    $purchase->update([
        'car_model' => $validatedData['car_model'],
        'interior_color' => $validatedData['interior_color'],
        'reference_number' => $validatedData['reference_number'],
        'purchase_invoice_number' => $validatedData['purchase_invoice_number'],
        'purchase_invoice_date' => date('Y-m-d', strtotime($validatedData['purchase_invoice_date'])),
        'paid' => $validatedData['paid'],
        'status' => $validatedData['status'],
        'dealers' => $validatedData['dealers'] ?? null,
        'deference' => $validatedData['deference'],
        'trim_level_id' => $validatedData['trimLevels'],
        'car_id' => $validatedData['car_id'], // Store cars value
    ]);

    return redirect()->route('purchase.index')->with('success', 'Purchase updated successfully');
}


public function destroy(Purchase $purchase)
{
    $purchase->delete();
    return redirect()->back()->with('success', 'Purchase deleted successfully.');
}

public function invoice($id)
{
    $purchase = Purchase::with(['dealer', 'car.transmission', 'trimLevel', 'production'])->findOrFail($id);
    // dd($purchase);
    return view('purchase.invoice' , compact('purchase'));
}


}
