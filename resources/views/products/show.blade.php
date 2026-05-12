@extends('app')

@section('title', $product->name)

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 fw-bold mb-0">
                    <i class="bi bi-box-seam me-2"></i> Detail Produk
                </h1>
                <p class="text-muted mb-0">{{ $product->name }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i> Edit
                </a>
                <button type="button" class="btn btn-danger" id="deleteBtn">
                    <i class="bi bi-trash me-2"></i> Hapus
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Panel foto dan ringkasan informasi utama produk --}}
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            {{-- Tampilkan foto produk atau placeholder jika belum ada --}}
            <div class="position-relative" style="height: 350px; overflow: hidden;">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="w-100 h-100 object-fit-cover">
                @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary-subtle">
                        <i class="bi bi-image text-secondary" style="font-size: 5rem;"></i>
                    </div>
                @endif

                {{-- Badge status stok pada pojok gambar --}}
                <div class="position-absolute top-0 end-0 p-3">
                    @php $status = $product->stock_status; @endphp
                    <span class="badge bg-{{ $status['class'] }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
                        {{ $status['label'] }}
                    </span>
                </div>
            </div>

            {{-- Informasi singkat produk --}}
            <div class="card-body">
                <h5 class="fw-bold mb-3">{{ $product->name }}</h5>

                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted">Kategori</small>
                    <p class="mb-0">
                        <span class="badge bg-light text-dark" style="padding: 0.5rem 1rem;">
                            {{ $product->category_name }}
                        </span>
                    </p>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted">Satuan</small>
                    <p class="h6 mb-0">{{ $product->unit }}</p>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted">Harga Jual</small>
                    <p class="h5 mb-0 text-primary">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                </div>

                <div>
                    <small class="text-muted">Harga Beli</small>
                    <p class="h6 mb-0">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail stok, harga, dan deskripsi produk --}}
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-info-circle me-2"></i> Informasi Stok
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- Ringkasan stok saat ini --}}
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-2 p-3 text-center">
                            <small class="text-muted d-block mb-2">Stok Saat Ini</small>
                            <h3 class="fw-bold text-primary mb-1">{{ $product->stock }}</h3>
                            <span class="badge bg-light text-dark">{{ $product->unit }}</span>
                        </div>
                    </div>

                    {{-- Batas minimum stok --}}
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-2 p-3 text-center">
                            <small class="text-muted d-block mb-2">Minimum Stok</small>
                            <h3 class="fw-bold text-warning mb-1">{{ $product->minimum_stock }}</h3>
                            <span class="badge bg-light text-dark">{{ $product->unit }}</span>
                        </div>
                    </div>

                    {{-- Informasi berat atau ukuran --}}
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-2 p-3 text-center">
                            <small class="text-muted d-block mb-2">Berat / Ukuran</small>
                            <h6 class="fw-bold mb-0">{{ $product->weight_size }}</h6>
                        </div>
                    </div>

                    {{-- Lokasi penyimpanan barang --}}
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-2 p-3 text-center">
                            <small class="text-muted d-block mb-2">Lokasi Penyimpanan</small>
                            <h6 class="fw-bold mb-0">{{ $product->storage_location }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi harga, profit, dan total nilai stok --}}
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-cash-coin me-2"></i> Informasi Keuangan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- Harga jual per unit --}}
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block mb-2">Harga Jual (per unit)</small>
                        <h5 class="fw-bold text-success mb-0">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</h5>
                    </div>

                    {{-- Harga beli per unit --}}
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block mb-2">Harga Beli (per unit)</small>
                        <h5 class="fw-bold text-info mb-0">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</h5>
                    </div>

                    {{-- Profit per unit --}}
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block mb-2">Profit per Unit</small>
                        <h5 class="fw-bold text-primary mb-0">Rp {{ number_format($product->getProfit(), 0, ',', '.') }}</h5>
                    </div>

                    {{-- Margin profit dalam persen --}}
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block mb-2">Margin Profit</small>
                        <h5 class="fw-bold text-primary mb-0">{{ number_format($product->getProfitMargin(), 2) }}%</h5>
                    </div>

                    {{-- Total nilai stok berdasarkan harga beli --}}
                    <div class="col-md-12">
                        <div class="bg-light p-3 rounded-2">
                            <small class="text-muted d-block mb-2">Total Nilai Stok (Cost)</small>
                            <h4 class="fw-bold text-danger mb-0">
                                Rp {{ number_format($product->getTotalStockValue(), 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Deskripsi produk jika tersedia --}}
        @if ($product->description)
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-file-text me-2"></i> Deskripsi Produk
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $product->description }}</p>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Riwayat waktu pembuatan dan update data produk --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Perubahan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Dibuat pada</small>
                        <p class="mb-0">{{ $product->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Terakhir diupdate</small>
                        <p class="mb-0">{{ $product->updated_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Form tersembunyi untuk proses hapus produk --}}
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('js')
<script>
// Menampilkan konfirmasi sebelum produk dihapus.
document.getElementById('deleteBtn').addEventListener('click', function() {
    Swal.fire({
        title: 'Hapus barang?',
        html: 'Data &quot;{{ $product->name }}&quot; akan dihapus secara<br>permanen dari sistem. Tindakan ini tidak dapat<br>dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = `{{ route('products.destroy', $product->id) }}`;
            form.submit();
        }
    });
});
</script>
@endpush
@endsection
