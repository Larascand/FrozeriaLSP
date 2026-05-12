@extends('app')

@section('title', 'Tambah Produk')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h1 class="h3 fw-bold mb-0">
            <i class="bi bi-plus-circle me-2"></i> Tambah Produk Baru
        </h1>
        <p class="text-muted">Isi form di bawah untuk menambahkan produk frozen food baru</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                {{-- Form input untuk menambahkan data produk baru --}}
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Area upload gambar produk --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-image me-2"></i> Foto Produk
                        </label>
                        <div class="border-2 border-dashed rounded-3 p-4 text-center cursor-pointer" 
                             id="imageDropZone" 
                             style="cursor: pointer;">
                            <i class="bi bi-cloud-upload" style="font-size: 2.5rem; color: #0099ff;"></i>
                            <p class="mt-2 mb-0">
                                <strong>Klik untuk upload atau drag & drop</strong>
                            </p>
                            <small class="text-muted">Format: JPG, PNG, JPEG | Max: 2MB</small>
                            <input type="file" 
                                   name="image" 
                                   id="imageInput" 
                                   class="d-none" 
                                   accept="image/*">
                        </div>
                        @if ($errors->has('image'))
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first('image') }}
                            </div>
                        @endif
                        <div id="imagePreview" class="mt-3"></div>
                    </div>

                    {{-- Input nama produk --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-box-seam me-2"></i> Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control rounded-2 @if ($errors->has('name')) is-invalid @endif" 
                               placeholder="Contoh: Ayam Fillet Beku Premium"
                               value="{{ old('name') }}"
                               required>
                        @if ($errors->has('name'))
                            <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                        @endif
                    </div>

                    {{-- Input kategori dan satuan produk --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-tag me-2"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select name="category_id" 
                                    class="form-select rounded-2 @if ($errors->has('category_id')) is-invalid @endif" 
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if (old('category_id') == $category->id) selected @endif>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @if ($errors->has('category_id'))
                                <div class="invalid-feedback">{{ $errors->first('category_id') }}</div>
                            @endif
                        </div>

                        {{-- Input satuan barang --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-rulers me-2"></i> Satuan <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="unit" 
                                   class="form-control rounded-2 @if ($errors->has('unit')) is-invalid @endif" 
                                   placeholder="Contoh: kg, pack, box, pcs, liter"
                                   value="{{ old('unit') }}"
                                   required>
                            @if ($errors->has('unit'))
                                <div class="invalid-feedback">{{ $errors->first('unit') }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Input stok dan batas minimum stok --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-diagram-3 me-2"></i> Jumlah Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="stock" 
                                   class="form-control rounded-2 @if ($errors->has('stock')) is-invalid @endif" 
                                   min="0"
                                   value="{{ old('stock', 0) }}"
                                   required>
                            @if ($errors->has('stock'))
                                <div class="invalid-feedback">{{ $errors->first('stock') }}</div>
                            @endif
                        </div>

                        {{-- Minimum stok untuk penanda stok menipis --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-exclamation-triangle me-2"></i> Minimum Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="minimum_stock" 
                                   class="form-control rounded-2 @if ($errors->has('minimum_stock')) is-invalid @endif" 
                                   min="0"
                                   value="{{ old('minimum_stock', 0) }}"
                                   required>
                            @if ($errors->has('minimum_stock'))
                                <div class="invalid-feedback">{{ $errors->first('minimum_stock') }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Input harga jual dan harga beli --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-cash-coin me-2"></i> Harga Jual (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="selling_price" 
                                   class="form-control rounded-2 @if ($errors->has('selling_price')) is-invalid @endif" 
                                   step="0.01"
                                   min="0"
                                   value="{{ old('selling_price', 0) }}"
                                   required>
                            @if ($errors->has('selling_price'))
                                <div class="invalid-feedback">{{ $errors->first('selling_price') }}</div>
                            @endif
                        </div>

                        {{-- Harga beli sebagai acuan modal --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-cash-coin me-2"></i> Harga Beli (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="purchase_price" 
                                   class="form-control rounded-2 @if ($errors->has('purchase_price')) is-invalid @endif" 
                                   step="0.01"
                                   min="0"
                                   value="{{ old('purchase_price', 0) }}"
                                   required>
                            @if ($errors->has('purchase_price'))
                                <div class="invalid-feedback">{{ $errors->first('purchase_price') }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Input berat atau ukuran barang --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-balscale me-2"></i> Berat / Ukuran <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="weight_size" 
                                   class="form-control rounded-2 @if ($errors->has('weight_size')) is-invalid @endif" 
                                   placeholder="Contoh: 1 kg, 500 g, 5 liter"
                                   value="{{ old('weight_size') }}"
                                   required>
                            @if ($errors->has('weight_size'))
                                <div class="invalid-feedback">{{ $errors->first('weight_size') }}</div>
                            @endif
                        </div>

                        {{-- Lokasi penyimpanan barang di gudang/freezer --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-geo-alt me-2"></i> Lokasi Penyimpanan <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="storage_location" 
                                   class="form-control rounded-2 @if ($errors->has('storage_location')) is-invalid @endif" 
                                   placeholder="Contoh: Rak A1, Freezer B2"
                                   value="{{ old('storage_location') }}"
                                   required>
                            @if ($errors->has('storage_location'))
                                <div class="invalid-feedback">{{ $errors->first('storage_location') }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Deskripsi tambahan untuk informasi produk --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-file-text me-2"></i> Deskripsi
                        </label>
                        <textarea name="description" 
                                  class="form-control rounded-2 @if ($errors->has('description')) is-invalid @endif" 
                                  rows="4" 
                                  placeholder="Deskripsi detail produk (opsional)">{{ old('description') }}</textarea>
                        @if ($errors->has('description'))
                            <div class="invalid-feedback">{{ $errors->first('description') }}</div>
                        @endif
                    </div>

                    {{-- Tombol simpan dan batal --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-2 save-changes-btn" style="display: inline-flex !important; align-items: center; justify-content: center; min-width: 180px; background-color: #0099ff !important; border-color: #0099ff !important; color: #ffffff !important; opacity: 1 !important; visibility: visible !important; position: relative; z-index: 2;">
                            <i class="bi bi-check-circle me-2"></i> Simpan Produk
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary rounded-2">
                            <i class="bi bi-x-circle me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Panel bantuan singkat untuk mengisi form --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-3 bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2"></i> Informasi Penting
                </h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        <strong>Foto Produk:</strong> Upload gambar produk untuk display lebih baik
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        <strong>Minimum Stok:</strong> Ketika stok mencapai angka ini, akan ditandai "Stok Menipis"
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        <strong>Harga:</strong> Harga jual digunakan untuk invoice, harga beli untuk cost calculation
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        <strong>Satuan:</strong> Gunakan satuan yang konsisten untuk setiap kategori produk
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
// Drag and Drop untuk upload gambar
const imageDropZone = document.getElementById('imageDropZone');
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');

imageDropZone.addEventListener('click', () => imageInput.click());

imageDropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    imageDropZone.classList.add('bg-light');
});

imageDropZone.addEventListener('dragleave', () => {
    imageDropZone.classList.remove('bg-light');
});

imageDropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    imageDropZone.classList.remove('bg-light');
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(files[0]);
        imageInput.files = dataTransfer.files;
        handleImageChange();
    }
});

imageInput.addEventListener('change', handleImageChange);

function handleImageChange() {
    const file = imageInput.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.innerHTML = `
                <div class="position-relative d-inline-block">
                    <img src="${e.target.result}" class="img-fluid rounded-2" style="max-height: 200px;">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                            onclick="removeImage()" style="margin: 5px;">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    imageInput.value = '';
    imagePreview.innerHTML = '';
}
</script>
@endpush
@endsection
