@extends('admin.layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Daftar Produk</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">
        <i class="fas fa-plus"></i> Tambah Produk
    </button>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td><img src="{{ $product->image }}" width="50" height="50" class="rounded object-cover"></td>
                <td>{{ $product->name }}</td>
                <td>Rp {{ number_format($product->price,0,',','.') }}</td>
                <td>
                    <button class="btn btn-sm btn-warning" onclick="editProduct({{ $product }})">Edit</button>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
            @csrf
            <input type="hidden" name="_method" value="POST" id="methodField">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <div class="border rounded p-3 text-center" id="dropzone" style="border-style: dashed;">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted"></i>
                            <p class="mt-2">Drag & drop gambar di sini, atau klik untuk memilih</p>
                            <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">
                        </div>
                        <div id="preview" class="mt-2 text-center"></div>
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

@push('scripts')
<script>
    // Drag & Drop Upload
    const dropzone = document.getElementById('dropzone');
    const imageInput = document.getElementById('imageInput');
    const preview = document.getElementById('preview');

    dropzone.addEventListener('click', () => imageInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('bg-light');
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('bg-light');
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('bg-light');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            imageInput.files = e.dataTransfer.files;
            showPreview(file);
        }
    });

    imageInput.addEventListener('change', (e) => {
        if (e.target.files[0]) showPreview(e.target.files[0]);
    });

    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-height:200px;">`;
        };
        reader.readAsDataURL(file);
    }

    // Edit Product
    function editProduct(product) {
        document.getElementById('modalTitle').innerText = 'Edit Produk';
        document.getElementById('productForm').action = "{{ url('admin/products') }}/" + product.id;
        document.getElementById('methodField').value = 'PUT';
        document.querySelector('[name="name"]').value = product.name;
        document.querySelector('[name="description"]').value = product.description;
        document.querySelector('[name="price"]').value = product.price;
        preview.innerHTML = `<img src="${product.image}" class="img-thumbnail" style="max-height:200px;">`;
        new bootstrap.Modal(document.getElementById('productModal')).show();
    }

    // Reset modal on close
    document.getElementById('productModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('productForm').reset();
        document.getElementById('methodField').value = 'POST';
        document.getElementById('productForm').action = "{{ route('admin.products.store') }}";
        preview.innerHTML = '';
    });
</script>
@endpush
@endsection