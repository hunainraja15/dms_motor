<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarModel;

class ModelController extends Controller
{
    public function index()
    {
        $models = CarModel::all();
        return view('model.index', compact('models'));
    }

    public function store(Request $request)
    {
        $model = new CarModel();
        $model->name = $request->name;
        $model->vin = $request->vin;
        $model->color = $request->color;
        $model->save();

        // Flash a success message
        return back()->with('success', 'Modello aggiunto con successo!');
    }

    public function destroy($id)
    {
        CarModel::find($id)->delete();

        // Flash a success message
        return back()->with('success', 'Modello eliminato con successo!');
    }

    public function update(Request $request, $id)
    {
        $model = CarModel::find($id);
        $model->name = $request->name;
        $model->vin = $request->vin;
        $model->color = $request->color;
        $model->save();

        // Flash a success message
        return back()->with('success', 'Modello aggiornato con successo!');
    }
}
