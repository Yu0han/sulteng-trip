<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Post;
use App\Models\Region;
use App\Models\TourPackage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'featured' => Destination::with('region', 'category')->where('is_featured', true)->orderBy('id')->take(4)->get(),
            'packages' => TourPackage::where('is_active', true)->with('destinations')->take(3)->get(),
            'categories' => Category::all(),
            'regionCount' => Region::count(),
            'posts' => Post::whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->take(3)->get(),
        ]);
    }
}
