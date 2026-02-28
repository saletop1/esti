@extends('layouts.app')

@section('title', 'Kontak Kami')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-teal-600 mb-8">Kontak Kami</h1>

    <div class="flex flex-col md:flex-row gap-8">
        <div class="md:w-1/2">
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-semibold mb-4">Informasi Kontak</h2>
                <p class="mb-2"><i class="fas fa-map-marker-alt text-teal-600 w-6 inline-block"></i> Tegalsari Barat II/30, Semarang, Indonesia 50251</p>
                <p class="mb-2"><i class="fas fa-phone text-teal-600 w-6 inline-block"></i> +62 821-3828-0770 | +62 812-9059-7467</p>
                <p class="mb-2"><i class="fas fa-envelope text-teal-600 w-6 inline-block"></i> rempahjowoje25@gmail.com</p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-600 hover:text-teal-600"><i class="fab fa-instagram fa-2x"></i></a>
                    <a href="#" class="text-gray-600 hover:text-teal-600"><i class="fab fa-facebook fa-2x"></i></a>
                    <a href="#" class="text-gray-600 hover:text-teal-600"><i class="fab fa-whatsapp fa-2x"></i></a>
                </div>
            </div>
        </div>
        <div class="md:w-1/2">
            <div class="bg-white p-6 rounded shadow h-96">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.865561509922!3d-6.175110393823295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sMonas!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection