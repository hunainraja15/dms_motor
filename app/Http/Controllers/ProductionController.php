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

        return redirect()->route('production_phases.index')->with('success', 'Fase di produzione creata con successo!');
    }

    public function update(Request $request, Production $production_phase)
    {

        
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:255',
        ]);

        $production_phase->update($request->all());

        return redirect()->route('production_phases.index')->with('success', 'Fase di produzione aggiornata con successo!');
    }

    public function destroy(Production $production_phase)
    {
        $production_phase->delete();

        return redirect()->route('production_phases.index')->with('success', 'Fase di produzione eliminata con successo!');
    }
    public function car_production()
    {
        $phases = Production::with('cars')->get();

        return view('production.car_production' , compact('phases'));
    }

    

}
