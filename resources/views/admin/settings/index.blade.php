@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Pengaturan Kontak</h1>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $settings['address'] ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Embed Google Maps (src URL)</label>
            <input type="text" name="map" class="form-control" value="{{ $settings['map'] ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Nomor WhatsApp (untuk tombol pesan)</label>
            <input type="text" name="whatsapp" class="form-control" value="{{ $settings['whatsapp'] ?? env('WHATSAPP_NUMBER') }}">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
    </form>
</div>
@endsection