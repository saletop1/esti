@extends('admin.layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Galeri</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#galleryModal">
        <i class="fas fa-plus"></i> Tambah Gambar
    </button>
</div>

<div class="bg-white rounded shadow p-4">
    <div id="galleryGrid" class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($galleries as $gallery)
        <div class="relative group" data-id="{{ $gallery->id }}">
            <img src="{{ $gallery->image }}" class="w-full h-32 object-cover rounded shadow">
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus gambar?')"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul (opsional)</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Simple Drag & Drop Reordering (optional) -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    const el = document.getElementById('galleryGrid');
    if (el) {
        new Sortable(el, {
            animation: 150,
            onEnd: function(evt) {
                const order = [];
                document.querySelectorAll('#galleryGrid > div').forEach(div => {
                    order.push(div.dataset.id);
                });
                fetch('{{ route('admin.galleries.order') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ order: order })
                });
            }
        });
    }
</script>
@endpush
@endsection