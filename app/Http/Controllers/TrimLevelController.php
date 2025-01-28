<?php

namespace App\Http\Controllers;

use App\Models\TrimLevel;
use App\Models\CarModel;
use Illuminate\Http\Request;

class TrimLevelController extends Controller
{
    public function index()
{
    $trim_levels = TrimLevel::with('model')->get();
    $models = CarModel::all(); // Get all models for the dropdown
    return view('trim_level.index', compact('trim_levels', 'models'));
}

public function store(Request $request)
{
    
    $request->validate([
        'model_id' => 'required|exists:models,id',
        'name' => 'required|string|max:255',
        'base_price' => 'required|numeric',
        'description' => 'nullable|string',
    ]);

    TrimLevel::create($request->all());
    return redirect()->route('trim_level.index')->with('success', 'Livello di allestimento creato con successo.');
}

public function update(Request $request, TrimLevel $trim_level)
{
    $request->validate([
        'model_id' => 'required|exists:models,id',
        'name' => 'required|string|max:255',
        'base_price' => 'required|numeric',
        'description' => 'nullable|string',
    ]);

    $trim_level->update($request->all());
    return redirect()->route('trim_level.index')->with('success', 'Livello di allestimento aggiornato con successo.');
}

    public function destroy(TrimLevel $trim_level)
    {
        $trim_level->delete();
        return redirect()->route('trim_level.index')->with('success', 'Livello di allestimento eliminato con successo.');
    }
}
