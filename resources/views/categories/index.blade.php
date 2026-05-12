@extends('app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 fw-bold mb-0">
                <i class="bi bi-tag me-2"></i> Kelola Kategori
            </h1>
            <p class="text-muted mb-0">Atur kategori produk frozen food</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary rounded-2 save-changes-btn" style="display: inline-flex !important; align-items: center; justify-content: center; min-width: 180px; background-color: #0099ff !important; border-color: #0099ff !important; color: #ffffff !important; opacity: 1 !important; visibility: visible !important; position: relative; z-index: 2;">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </a>
    </div>
</div>

<!-- content begins above (moved add button into header row) -->

{{-- Tabel daftar kategori beserta jumlah produk di dalamnya --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0">Daftar Kategori</h5>
            </div>
            <div class="card-body p-0">
                @if ($categories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="35%">Nama Kategori</th>
                                    <th width="20%">Jumlah Produk</th>
                                    <th width="20%">Tanggal Dibuat</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Nomor urut sederhana untuk daftar kategori --}}
                                @php $no = 1; @endphp
                                @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <strong>{{ $category->name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $category->products_count }} Produk</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $category->created_at ? $category->created_at->format('d M Y, H:i') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('categories.edit', $category->id) }}" 
                                           class="btn btn-sm btn-warning text-dark" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger delete-btn" 
                                                data-category-id="{{ $category->id }}"
                                                data-category-name="{{ $category->name }}"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada kategori. 
                            <a href="{{ route('categories.create') }}">Tambah kategori baru</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Form tersembunyi untuk menghapus kategori --}}
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('js')
<script>
// Menampilkan konfirmasi agar penghapusan kategori lebih aman.
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const categoryId = this.dataset.categoryId;
        const categoryName = this.dataset.categoryName;
        
        Swal.fire({
            title: 'Hapus Kategori?',
            html: `Data &quot;${categoryName}&quot; akan dihapus secara<br>permanen dari sistem. Tindakan ini tidak dapat<br>dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deleteForm');
                form.action = `{{ url('categories') }}/${categoryId}`;
                form.submit();
            }
        });
    });
});
</script>
@endpush
@endsection
