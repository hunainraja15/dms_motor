<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DealerController extends Controller
{
    public function index()
    {
        $dealers = User::where('role', 'Dealer')->get();
        return view('dealer.index', compact('dealers'));
    }


    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|max:15',
        'city' => 'required|string|max:255',
        'status' => 'required|in:Active,Inactive',
        'password' => 'required|string|min:8',
    ]);
// dd($request->all());
    // Create dealer
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->city = $request->city;
    $user->status = $request->status;
    $user->role = 'Dealer';
    $user->password = Hash::make($request->password);
    $user->save();

    return redirect()->route('dealer.index')->with('success', 'Rivenditore creato con successo!');
}

public function update(Request $request, $dealer_id)
{

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $dealer_id,  
        'phone' => 'required|string|max:15',
        'city' => 'required|string|max:255',
        'status' => 'required|in:Active,Inactive',
        'password' => 'nullable|string|min:8',  
    ]);
    
    try {

    $dealer = User::findOrFail($dealer_id);
    $dealer->name = $request->name;
    $dealer->email = $request->email;
    $dealer->phone = $request->phone;
    $dealer->city = $request->city;
    $dealer->status = $request->status;
    $dealer->role = 'Dealer';
    
    // Only update password if it's provided
    if ($request->password) {
        $dealer->password = Hash::make($request->password);
    }
    
    $dealer->save();
    
    return redirect()->route('dealer.index')->with('success', 'Rivenditore aggiornato con successo!');

} catch (\Exception $e) {
    return redirect()->back()
        ->withInput()
        ->with('edit_id', $dealer_id) // Flash session for reopening modal
        ->withErrors($e->getMessage()); // Flash error message
}
}    
    public function destroy($dealer_id)
    {
        $dealer = User::findOrFail($dealer_id);
        $dealer->delete();
        return redirect()->route('dealer.index')->with('success', 'Il rivenditore è stato eliminato con successo.');
    }
}
