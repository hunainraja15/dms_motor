<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use App\Models\TrimLevel;
use App\Models\Accessory;
use App\Models\Purchase;
use App\Models\Transmission;
use App\Models\Car;
use Illuminate\Support\Facades\DB;


class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function verify()
    {
        if(Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer') {
            $lastMonth = now()->subMonth();
$currentMonth = now();

// Dealers Data
$lastMonthDealers = User::where('role', 'Dealer')
    ->whereMonth('created_at', $lastMonth->month)
    ->whereYear('created_at', $lastMonth->year)
    ->count();

$currentMonthDealers = User::where('role', 'Dealer')
    ->whereMonth('created_at', $currentMonth->month)
    ->whereYear('created_at', $currentMonth->year)
    ->count();

$percentageChange = $lastMonthDealers > 0 
    ? (($currentMonthDealers - $lastMonthDealers) / $lastMonthDealers) * 100 
    : ($currentMonthDealers > 0 ? 100 : 0);

$data = [
    'dealers' => $currentMonthDealers,
    'percentageChange' => round($percentageChange, 2),
];

// Seller Data
$lastMonthSellers = User::where('role', 'Seller')
    ->whereMonth('created_at', $lastMonth->month)
    ->whereYear('created_at', $lastMonth->year)
    ->count();

$currentMonthSellers = User::where('role', 'Seller')
    ->whereMonth('created_at', $currentMonth->month)
    ->whereYear('created_at', $currentMonth->year)
    ->count();

$percentageChange = $lastMonthSellers > 0 
    ? (($currentMonthSellers - $lastMonthSellers) / $lastMonthSellers) * 100 
    : ($currentMonthSellers > 0 ? 100 : 0);

$data = [
    'Sellers' => $currentMonthSellers,
    'percentageChange' => round($percentageChange, 2),
];

// Accessories Data
$lastMonthAccessories = Accessory::whereMonth('created_at', $lastMonth->month)
    ->whereYear('created_at', $lastMonth->year)
    ->count();

$currentMonthAccessories = Accessory::whereMonth('created_at', $currentMonth->month)
    ->whereYear('created_at', $currentMonth->year)
    ->count();

$accessoriesPercentageChange = $lastMonthAccessories > 0 
    ? (($currentMonthAccessories - $lastMonthAccessories) / $lastMonthAccessories) * 100 
    : ($currentMonthAccessories > 0 ? 100 : 0);

$data['accessories'] = $currentMonthAccessories;
$data['accessoriesPercentageChange'] = round($accessoriesPercentageChange, 2);

// Trim Levels Data (Last Month & Current Month)
$lastMonthTrimLevels = TrimLevel::whereMonth('created_at', $lastMonth->month)
    ->whereYear('created_at', $lastMonth->year)
    ->count();

$currentMonthTrimLevels = TrimLevel::whereMonth('created_at', $currentMonth->month)
    ->whereYear('created_at', $currentMonth->year)
    ->count();

$trimLevelsPercentageChange = $lastMonthTrimLevels > 0 
    ? (($currentMonthTrimLevels - $lastMonthTrimLevels) / $lastMonthTrimLevels) * 100 
    : ($currentMonthTrimLevels > 0 ? 100 : 0);

$data['trim_levels'] = $currentMonthTrimLevels;
$data['trimLevelsPercentageChange'] = round($trimLevelsPercentageChange, 2);


 // Fetch last 5 unique dates with accessory count
 $accessoriesData = DB::table('accessories')
 ->selectRaw('DATE(created_at) as date, COUNT(id) as count')
 ->groupBy('date')
 ->orderByDesc('date')
 ->limit(5)
 ->get()
 ->sortBy('date'); // Sort in ascending order for proper chart display

// Extracting data for chart
$data['labels'] = $accessoriesData->pluck('date')->map(fn($date) => date('M d', strtotime($date))); // Format: "Jun 10"
$data['data'] = $accessoriesData->pluck('count');// Values for chart
$purchases = Purchase::with(['interiorColor', 'dealer', 'trimLevel', 'car'])->limit(10)->get();

// General counts
$generalCounts = [
    'trim_levels' => TrimLevel::count(),
    'accessories' => DB::table('accessories')->count(),
    'transmissions' => Transmission::count(),
    'cars' => Car::count(),
];

$labels = ['Trim Levels', 'Accessories', 'Transmissions', 'Cars'];
$values = array_values($generalCounts); // Extract counts



return view('dashboard', $data , compact('purchases', 'data', 'labels', 'values'));



        }
        
        // If the user is either Seller or Dealer, prevent access and don't show dashboard
        if(Auth::user()->role == 'Seller' || Auth::user()->role == 'Dealer') {
            // dd('Access denied');
            return redirect()->route('model.index'); // or any other route you want to redirect to
        }
        
    }
}
