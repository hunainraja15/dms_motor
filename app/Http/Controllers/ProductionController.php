<?php

namespace App\Http\Controllers;

use App\Models\Production;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {

        $phases = Production::all();

        return view('production.index', compact('phases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:255',
        ]);

        Production::create($request->all());

        return redirect()->route('production_phases.index')->with('success', 'Production phase created successfully!');
    }

    public function update(Request $request, Production $production_phase)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:255',
        ]);

        $production_phase->update($request->all());

        return redirect()->route('production_phases.index')->with('success', 'Production phase updated successfully!');
    }

    public function destroy(Production $production_phase)
    {
        $production_phase->delete();

        return redirect()->route('production_phases.index')->with('success', 'Production phase deleted successfully!');
    }
}
