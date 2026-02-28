@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Statistik Pengunjung</h1>

    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">Total Kunjungan</h3>
            <p class="text-3xl font-bold">{{ $totalVisits }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">Kunjungan Hari Ini</h3>
            <p class="text-3xl font-bold">{{ $visitsToday }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">Pengunjung Unik (Hari Ini)</h3>
            <p class="text-3xl font-bold">{{ $uniqueVisitorsToday }}</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-4">Halaman Terpopuler</h3>
            <table class="w-full">
                @foreach($popularPages as $page)
                <tr class="border-b">
                    <td class="py-2">{{ $page->url }}</td>
                    <td class="py-2 text-right">{{ $page->total }} kunjungan</td>
                </tr>
                @endforeach
            </table>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-4">Kunjungan Terbaru</h3>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left">IP</th>
                        <th class="text-left">Halaman</th>
                        <th class="text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentVisits as $visit)
                    <tr class="border-b">
                        <td class="py-1">{{ $visit->ip_address }}</td>
                        <td class="py-1 truncate max-w-xs">{{ $visit->url }}</td>
                        <td class="py-1">{{ $visit->visited_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection