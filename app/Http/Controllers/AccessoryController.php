<?php

namespace App\Http\Controllers;

use App\Models\Accessory;
use App\Models\TrimLevel;
use Illuminate\Http\Request;

class AccessoryController extends Controller
{
    public function index()
    {
        $accessories = Accessory::all();
        $trim_levels = TrimLevel::all();
        return view('accessories.index', compact('accessories', 'trim_levels'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'trim_levels' => 'required|array',
            'vat_price' => 'required|numeric|min:0|max:99999999.99',
        ]);

        // Create a new accessory
        $accessory = Accessory::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'vat_price' => $request->vat_price,
        ]);

        // Attach the selected trim levels to the accessory
        $accessory->trimLevels()->attach($request->trim_levels);

        // Redirect back with success message
        return redirect()->route('accessories.index')->with('success', 'Accessorio creato e associato con successo ai livelli di allestimento.');
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'trim_levels' => 'required|array', // Ensure trim levels are provided
        ]);

        // Find the accessory by ID
        $accessory = Accessory::findOrFail($id);

        // Update the accessory details
        $accessory->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        // Sync the trim levels (to update the pivot table)
        $accessory->trimLevels()->sync($request->trim_levels);

        // Redirect back with success message
        return redirect()->route('accessories.index')->with('success', 'Accessorio aggiornato e associato con successo ai livelli di allestimento.');
    }

    public function destroy($id)
    {
        $accessory = Accessory::findOrFail($id);
        $accessory->trimLevels()->detach(); // Detach from trim levels before deletion
        $accessory->delete();

        return redirect()->route('accessories.index')->with('success', 'Accessorio eliminato correttamente.');
    }
}
