<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transmission;

class TransmissionController extends Controller
{
    public function index()
    {
        $transmissions = Transmission::all();
        return view('transmissions.index', compact('transmissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Transmission::create($request->only('name'));
        return redirect()->back()->with('success', 'Trasmissione creata con successo!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'edit_name' => 'required|string|max:255',
        ]);

        $transmission = Transmission::findOrFail($id);
        $transmission->update(['name' => $request->edit_name]);

        return redirect()->back()->with('success', 'Trasmissione aggiornata con successo!')->with('edit_id', $id);
    }

    public function destroy($id)
    {
        Transmission::destroy($id);
        return redirect()->back()->with('success', 'Trasmissione eliminata con successo!');
    }
}
