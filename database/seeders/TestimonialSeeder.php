<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $testimonials = [
        ['name' => 'Andi', 'comment' => 'Produknya bagus, cepat sampai!', 'rating' => 5],
        ['name' => 'Budi', 'comment' => 'Pelayanan ramah, recommended!', 'rating' => 4],
        ['name' => 'Citra', 'comment' => 'Kualitas terbaik, akan order lagi', 'rating' => 5],
    ];
    foreach ($testimonials as $t) {
        Testimonial::create($t);
    }
}
}
