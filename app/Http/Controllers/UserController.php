<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $users = User::all(); 
    return view('user.index', compact('users'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|numeric',
            'role' => 'required|in:SuperAdmin,Admin,Dealer,Seller',
        ]);
    
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        $user->role = $request->role;
        $user->save();
    
        return redirect()->route('user.index')->with('success', 'Utente creato con successo!');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate the form input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
            'phone' => 'required|string|max:15',
            'role' => 'required|string|in:SuperAdmin,Admin,Dealer,Seller',
        ]);
    
        $user = User::findOrFail($id);
    
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'];
        $user->role = $validatedData['role'];
    
        // Update the password only if provided
        if (!empty($validatedData['password'])) {
            $user->password = bcrypt($validatedData['password']);
        }
    
        $user->save();
    
        return redirect()
            ->back()
            ->with('success', 'Utente aggiornato con successo!');
    }
    
    public function status(Request $request) {
        // Validate the request data
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:Active,Inactive',
        ]);
    
        $user = User::find($request->user_id);
    
        if ($user) {
            $user->status = $request->status;
            $user->save();
    
            // Add success message to session
            return response()->json([
                'status' => 'success',
                'message' => 'User status updated successfully!'
            ]);
        }
    
        return response()->json([
            'status' => 'error',
            'message' => 'User not found.'
        ], 404);
    }
    
    
    
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()->route('user.index')->with('success', 'Utente eliminato con successo! ');
}

public function filter(Request $request)
{
    $role = $request->input('role');
    $users = User::when($role, function ($query, $role) {
        return $query->where('role', $role);
    })->get();

    return view('user.index', compact('users'));
}


}
