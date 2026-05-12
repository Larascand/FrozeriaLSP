@extends('app')

@section('title', 'Dashboard')



@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h1 class="h3 fw-bold mb-0">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </h1>
        <p class="text-muted">Selamat datang di Frozeria - Sistem Stok Opname Frozen Food</p>
    </div>
</div>

{{-- Ringkasan statistik utama untuk memantau kondisi inventori --}}
<div class="row mb-4">
    {{-- Card total produk --}}
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Total Produk</p>
                        <h2 class="h2 fw-bold text-primary mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div class="bg-primary-light p-3 rounded-3">
                        <i class="bi bi-box-seam text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card total kategori --}}
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Total Kategori</p>
                        <h2 class="h2 fw-bold text-info mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <div class="bg-info-light p-3 rounded-3">
                        <i class="bi bi-tag text-info" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card stok menipis --}}
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Stok Menipis</p>
                        <h2 class="h2 fw-bold text-warning mb-0">{{ $lowStock }}</h2>
                    </div>
                    <div class="bg-warning-light p-3 rounded-3">
                        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card stok habis --}}
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Stok Habis</p>
                        <h2 class="h2 fw-bold text-danger mb-0">{{ $outOfStock }}</h2>
                    </div>
                    <div class="bg-danger-light p-3 rounded-3">
                        <i class="bi bi-x-circle text-danger" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Form pencarian dan filter untuk menyaring produk di dashboard --}}
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <form method="GET" action="{{ route('dashboard') }}" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="bi bi-search me-2"></i> Cari Produk
                        </label>
                        <input type="text"
                               name="search"
                               class="form-control rounded-2"
                               placeholder="Cari nama produk..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-funnel me-2"></i> Filter Kategori
                        </label>
                        <select name="category_id" class="form-select rounded-2">
                            <option value="">-- Semua Kategori --</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @if ($categoryId == $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-info w-100 rounded-2">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Tabel daftar produk yang menampilkan data stok dan aksi utama --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-box-seam me-2"></i> Daftar Produk
                </h5>
                <div class="d-flex gap-2 flex-wrap justify-content-end">
                    <a href="{{ route('products.create') }}" class="btn btn-primary rounded-2 save-changes-btn" style="display: inline-flex !important; align-items: center; justify-content: center; min-width: 180px; background-color: #0099ff !important; border-color: #0099ff !important; color: #ffffff !important; opacity: 1 !important; visibility: visible !important; position: relative; z-index: 2;">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Nama Produk</th>
                                    <th width="16%">Kategori</th>
                                    <th width="14%">Stok</th>
                                    <th width="16%">Harga Jual</th>
                                    <th width="19%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Nomor urut disesuaikan dengan halaman pagination --}}
                                @php $no = ($products->currentPage() - 1) * 10 + 1; @endphp
                                @foreach ($products as $product)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td><strong>{{ $product->name }}</strong></td>
                                    <td><span class="badge bg-light text-dark">{{ $product->category_name }}</span></td>
                                    <td>{{ $product->stock }} {{ $product->unit }}</td>
                                    <td>
                                        <strong class="text-primary">
                                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger delete-btn"
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer bg-light p-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="text-muted small">
                                Menampilkan {{ $products->firstItem() }} hingga {{ $products->lastItem() }}
                                dari {{ $products->total() }} produk
                            </span>
                            <nav>
                                {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Tidak ada produk ditemukan. <a href="{{ route('products.create') }}">Tambah produk baru</a></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Form tersembunyi untuk proses hapus data produk --}}
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('js')
<script>
// Menjalankan dialog konfirmasi sebelum produk dihapus.
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const productName = this.dataset.productName;

        Swal.fire({
            title: 'Hapus barang?',
            html: `Data &quot;${productName}&quot; akan dihapus secara<br>permanen dari sistem. Tindakan ini tidak dapat<br>dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deleteForm');
                form.action = `{{ url('products') }}/${productId}`;
                form.submit();
            }
        });
    });
});
</script>
@endpush
@endsection
