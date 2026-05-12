@extends('app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h1 class="h3 fw-bold mb-0">
            <i class="bi bi-plus-circle me-2"></i> Tambah Kategori Baru
        </h1>
        <p class="text-muted">Buat kategori produk frozen food baru</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                {{-- Form untuk menambahkan kategori baru --}}
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    {{-- Input nama kategori --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-tag me-2"></i> Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control rounded-2 @if ($errors->has('name')) is-invalid @endif" 
                               placeholder="Contoh: Daging & Seafood"
                               value="{{ old('name') }}"
                               required>
                        @if ($errors->has('name'))
                            <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                        @endif
                    </div>

                    {{-- Deskripsi tambahan untuk kategori --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-file-text me-2"></i> Deskripsi
                        </label>
                        <textarea name="description" 
                                  class="form-control rounded-2 @if ($errors->has('description')) is-invalid @endif" 
                                  rows="4" 
                                  placeholder="Deskripsi kategori (opsional)">{{ old('description') }}</textarea>
                        @if ($errors->has('description'))
                            <div class="invalid-feedback">{{ $errors->first('description') }}</div>
                        @endif
                    </div>

                    {{-- Tombol simpan dan batal --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-2 save-changes-btn" style="display: inline-flex !important; align-items: center; justify-content: center; min-width: 180px; background-color: #0099ff !important; border-color: #0099ff !important; color: #ffffff !important; opacity: 1 !important; visibility: visible !important; position: relative; z-index: 2;">
                            <i class="bi bi-check-circle me-2"></i> Simpan Kategori
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary rounded-2">
                            <i class="bi bi-x-circle me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tips singkat saat membuat kategori --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2"></i> Tips Membuat Kategori
                </h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        Gunakan nama kategori yang singkat dan jelas
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        Hindari nama kategori yang terlalu panjang
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        Setiap kategori hanya dapat dibuat sekali (unique)
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        Deskripsi dapat digunakan untuk penjelasan lebih detail
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-2"></i>
                        Setelah dibuat, kategori dapat diedit atau dihapus
                    </li>
                </ul>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3 mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-bookmark me-2"></i> Contoh Kategori
                </h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">• Daging & Seafood</li>
                    <li class="mb-2">• Sayuran Beku</li>
                    <li class="mb-2">• Produk Jadi</li>
                    <li class="mb-2">• Buah-buahan</li>
                    <li class="mb-2">• Roti & Pastry</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
