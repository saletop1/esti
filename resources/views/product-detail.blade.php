@extends('layouts.app')

@section('title', 'Produk Kami')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-teal-600 mb-8">Produk Kami</h1>

    <!-- Grid Produk -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-300 flex items-center justify-center text-gray-600">No Image</div>
            @endif
            <div class="p-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($product->description, 80) }}</p>
                <p class="text-lg font-bold text-teal-700 mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text=Halo%20saya%20ingin%20memesan%20produk%20{{ urlencode($product->name) }}" 
                   target="_blank" 
                   class="block w-full bg-green-500 hover:bg-green-600 text-white text-center py-2 rounded transition">
                    <i class="fab fa-whatsapp mr-2"></i>Pesan via WhatsApp
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-500">Belum ada produk.</div>
        @endforelse
    </div>
</div>
@endsection