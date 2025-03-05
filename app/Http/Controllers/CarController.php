<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\TrimLevel;
use App\Models\Transmission;
use App\Models\Production;

class CarController extends Controller
{
    public function index()
    {
        $data['cars'] = Car::with('model', 'trimLevel', 'transmission', 'production')->get();
        $data['models'] = CarModel::all();
        $data['trim_levels'] = TrimLevel::all();
        $data['transmissions'] = Transmission::all();
        $data['productions'] = Production::all();
        $data['cars']->toArray();
        return view('cars.index', $data);
    }

    public function create()
    {
        $data['models'] = CarModel::all();
        $data['trim_levels'] = TrimLevel::all();
        $data['transmissions'] = Transmission::all();
        
        return view('cars.create', $data);
    }

    public function store(Request $request)
    {
                                                                                                                                                                                                           
        $validated = $request->validate([
            
            'trim_level_id' => 'required|exists:trim_levels,id',
            'production_id' => 'required|exists:productions,id',
            'fuel_type' => 'required|string',
            'status' => 'required|string',
            'transmission_id' => 'required|exists:transmissions,id',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'vat_price' => 'required|numeric|min:0|max:99999999.99',
        ]);
        
        Car::create([
            
            'trim_level_id' => $validated['trim_level_id'],
            'production_id' => $validated['production_id'],
            'fuel_type' => $validated['fuel_type'],
            'status' => $validated['status'],
            'transmission_id' => $validated['transmission_id'],
            'price' => $validated['price'],
            'vat_price' => $validated['vat_price'],
        ]);

        return redirect()->route('cars.index')->with('success', "Configurazione dell'auto aggiunta con successo.");
    }

    public function edit($id)
    {
        $car = Car::findOrFail($id);
        $data['car'] = $car;
        $data['models'] = CarModel::all();
        $data['trim_levels'] = TrimLevel::all();
        $data['transmissions'] = Transmission::all();
        return view('cars.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            
            'trim_level_id' => 'required|exists:trim_levels,id',
            'production_id' => 'required|exists:productions,id',
            'fuel_type' => 'required|string',
            'status' => 'required|string',
            'transmission_id' => 'required|exists:transmissions,id',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'vat_price' => 'required|numeric|min:0|max:99999999.99',
        ]);
        
        Car::where('id' , $id)->update([
            
            'trim_level_id' => $validated['trim_level_id'],
            'production_id' => $validated['production_id'],
            'fuel_type' => $validated['fuel_type'],
            'status' => $validated['status'],
            'transmission_id' => $validated['transmission_id'],
            'price' => $validated['price'],
            'vat_price' => $validated['vat_price'],
        ]);


        return redirect()->route('cars.index')->with('success', "Configurazione dell'auto aggiornata con successo.");
    }

    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->route('cars.index')->with('success', "Configurazione dell'auto eliminata con successo.");
    }
}
