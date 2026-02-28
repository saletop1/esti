@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Daftar Testimoni</h1>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Komentar</th>
                <th>Rating</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($testimonials as $testimonial)
            <tr>
                <td>{{ $testimonial->name }}</td>
                <td>{{ \Str::limit($testimonial->comment, 50) }}</td>
                <td>{{ $testimonial->rating }} ★</td>
                <td>
                    @if($testimonial->is_approved)
                        <span class="badge bg-success">Disetujui</span>
                    @else
                        <span class="badge bg-warning">Pending</span>
                    @endif
                </td>
                <td>
                    @if(!$testimonial->is_approved)
                    <form action="{{ route('admin.testimonials.approve', $testimonial) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-success">Setujui</button>
                    </form>
                    @endif
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection