@extends('app')

@section('title', 'Daftar Produk')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">
                        <i class="bi bi-box-seam me-2"></i> Daftar Produk
                    </h1>
                    <p class="text-muted mb-0">Kelola inventori produk frozen food Anda</p>
                </div>
                <a href="{{ route('products.create') }}" class="btn btn-primary rounded-2 save-changes-btn" style="display: inline-flex !important; align-items: center; justify-content: center; min-width: 180px; background-color: #0099ff !important; border-color: #0099ff !important; color: #ffffff !important; opacity: 1 !important; visibility: visible !important; position: relative; z-index: 2;">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Produk
                </a>
        </div>
    </div>
</div>

{{-- Form untuk pencarian dan filter produk --}}
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <form method="GET" action="{{ route('products.index') }}" class="row g-3">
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
                            <option value="{{ $category->id }}" 
                                    @if ($categoryId == $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">&nbsp;</label>
                        <button type="submit" class="btn btn-info w-100 rounded-2">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Daftar produk lengkap dengan status stok dan tombol aksi --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">Daftar Produk</h5>
            </div>
            <div class="card-body p-0">
                @if ($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Nama Produk</th>
                                    <th width="12%">Kategori</th>
                                    <th width="10%">Stok</th>
                                    <th width="8%">Status</th>
                                    <th width="12%">Harga Jual</th>
                                    <th width="18%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Penomoran mengikuti halaman pagination --}}
                                @php $no = ($products->currentPage() - 1) * 10 + 1; @endphp
                                @foreach ($products as $product)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $product->category_name }}</span>
                                    </td>
                                    <td>
                                        {{ $product->stock }} {{ $product->unit }}
                                    </td>
                                    <td>
                                        @php $status = $product->stock_status; @endphp
                                        <span class="badge bg-{{ $status['class'] }}">
                                            {{ $status['label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">
                                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <a href="{{ route('products.show', $product->id) }}" 
                                           class="btn btn-sm btn-info text-white" 
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product->id) }}" 
                                           class="btn btn-sm btn-warning text-dark" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger delete-btn" 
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

                    {{-- Navigasi halaman agar daftar produk tetap ringkas --}}
                    <div class="card-footer bg-light p-3">
                        <div class="d-flex justify-content-between align-items-center">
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
                        <p class="text-muted mt-3">Tidak ada produk ditemukan. 
                            <a href="{{ route('products.create') }}">Tambah produk baru</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Form tersembunyi untuk menghapus produk lewat JavaScript --}}
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('js')
<script>
// Menampilkan konfirmasi sebelum produk benar-benar dihapus.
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
