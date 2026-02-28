<?php
namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::where('is_approved', true)->latest()->get();
        return view('testimonials', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'comment' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimonial::create([
            'name' => $request->name,
            'comment' => $request->comment,
            'rating' => $request->rating,
            'is_approved' => false,
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Testimoni Anda akan ditampilkan setelah disetujui.');
    }
}