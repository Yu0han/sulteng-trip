<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;
use Illuminate\View\View;

class TourPackageController extends Controller
{
    public function index(): View
    {
        return view('packages.index', [
            'packages' => TourPackage::where('is_active', true)->with('destinations.region')->orderBy('price_per_person')->get(),
        ]);
    }

    public function show(TourPackage $package): View
    {
        abort_unless($package->is_active, 404);

        $package->load('itineraryItems', 'destinations.region');

        return view('packages.show', [
            'package' => $package,
            'schedules' => $package->schedules()
                ->whereDate('departure_date', '>=', now()->toDateString())
                ->whereColumn('booked', '<', 'quota')
                ->get(),
        ]);
    }
}
