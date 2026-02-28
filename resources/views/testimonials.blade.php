@extends('layouts.app')

@section('title', 'Testimoni Pelanggan')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-teal-600 mb-8">Testimoni Pelanggan</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <!-- Grid Testimoni -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($testimonials as $testimonial)
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex text-yellow-400 mb-3">
                @for($i=1; $i<=5; $i++)
                    @if($i <= $testimonial->rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
            </div>
            <p class="text-gray-700 italic mb-4">"{{ $testimonial->comment }}"</p>
            <p class="font-semibold text-right">- {{ $testimonial->name }}</p>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-500">Belum ada testimoni.</div>
        @endforelse
    </div>

    <!-- Form Tambah Testimoni -->
    <div class="max-w-xl mx-auto mt-12 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Tulis Testimoni Anda</h2>
        <form method="POST" action="{{ route('testimonials.store') }}">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="comment" class="block text-gray-700 mb-1">Testimoni</label>
                <textarea name="comment" id="comment" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="rating" class="block text-gray-700 mb-1">Rating</label>
                <select name="rating" id="rating" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="5">5 ★</option>
                    <option value="4">4 ★</option>
                    <option value="3">3 ★</option>
                    <option value="2">2 ★</option>
                    <option value="1">1 ★</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-teal-600 text-white py-2 rounded hover:bg-teal-700 transition">Kirim Testimoni</button>
        </form>
    </div>
</div>
@endsection