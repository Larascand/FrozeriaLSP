@extends('app')

@section('title', 'Edit Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h1 class="h3 fw-bold mb-0">
            <i class="bi bi-pencil-square me-2"></i> Edit Kategori
        </h1>
        <p class="text-muted">Update informasi kategori {{ $category->name }}</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                {{-- Form untuk memperbarui kategori --}}
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Input nama kategori --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-tag me-2"></i> Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control rounded-2 @if ($errors->has('name')) is-invalid @endif" 
                               value="{{ old('name', $category->name) }}"
                               required>
                        @if ($errors->has('name'))
                            <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                        @endif
                    </div>

                    {{-- Deskripsi tambahan kategori --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-file-text me-2"></i> Deskripsi
                        </label>
                        <textarea name="description" 
                                  class="form-control rounded-2 @if ($errors->has('description')) is-invalid @endif" 
                                  rows="4">{{ old('description', $category->description) }}</textarea>
                        @if ($errors->has('description'))
                            <div class="invalid-feedback">{{ $errors->first('description') }}</div>
                        @endif
                    </div>

                    {{-- Tombol simpan perubahan dan batal --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-2 save-changes-btn" style="display: inline-flex !important; align-items: center; justify-content: center; min-width: 180px; background-color: #0099ff !important; border-color: #0099ff !important; color: #ffffff !important; opacity: 1 !important; visibility: visible !important; position: relative; z-index: 2;">
                            <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary rounded-2">
                            <i class="bi bi-x-circle me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Info ringkas kategori yang sedang diedit --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2"></i> Informasi Kategori
                </h6>
                <ul class="list-unstyled small">
                    <li class="mb-3 pb-3 border-bottom">
                        <strong>Nama Kategori:</strong>
                        <br>{{ $category->name }}
                    </li>
                    <li class="mb-3 pb-3 border-bottom">
                        <strong>Total Produk:</strong>
                        <br><span class="badge bg-info">{{ $category->products_count }} Produk</span>
                    </li>
                    <li class="mb-3 pb-3 border-bottom">
                        <strong>Dibuat pada:</strong>
                        <br>{{ $category->created_at->format('d/m/Y H:i') }}
                    </li>
                    <li class="mb-3">
                        <strong>Diupdate:</strong>
                        <br>{{ $category->updated_at->format('d/m/Y H:i') }}
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
