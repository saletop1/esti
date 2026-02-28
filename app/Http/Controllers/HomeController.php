<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Visit;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProduct = Product::inRandomOrder()->first();
        $featuredProducts = Product::inRandomOrder()->limit(3)->get();
        $testimonials = Testimonial::where('is_approved', true)->latest()->take(3)->get();
        $totalVisits = Visit::count();
        $visitsToday = Visit::whereDate('visited_at', today())->count();

        return view('home', compact(
            'featuredProduct',
            'featuredProducts',
            'testimonials',
            'totalVisits',
            'visitsToday'
        ));
    }
}