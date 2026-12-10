<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $locale = app()->getLocale();
        $selectedRegions = array_filter((array) $request->input('wilayah', []));
        $category = $request->string('kategori')->toString();
        $search = trim($request->string('q')->toString());

        $destinations = Destination::with('region', 'category')
            ->when($selectedRegions, fn ($q) => $q->whereHas('region', fn ($r) => $r->whereIn('slug', $selectedRegions)))
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->whereRaw('lower(json_extract(name, ?)) like ?', ['$.'.$locale, '%'.mb_strtolower($search).'%'])
                ->orWhereRaw('lower(json_extract(name, ?)) like ?', ['$.id', '%'.mb_strtolower($search).'%'])))
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('destinations.index', [
            'destinations' => $destinations,
            'regions' => Region::withCount('destinations')->orderBy('name')->get(),
            'categories' => Category::all(),
            'selectedRegions' => $selectedRegions,
            'category' => $category,
            'search' => $search,
        ]);
    }

    public function show(Destination $destination): View
    {
        $destination->load('region', 'category', 'tourPackages');

        return view('destinations.show', [
            'destination' => $destination,
            'related' => Destination::with('region', 'category')
                ->where('category_id', $destination->category_id)
                ->whereKeyNot($destination->id)
                ->take(3)
                ->get(),
        ]);
    }
}
