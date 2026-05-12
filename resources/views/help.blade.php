@extends('app')

@section('title', 'Bantuan & Tutorial')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h1 class="h3 fw-bold mb-0">
            <i class="bi bi-question-circle me-2"></i> Panduan Penggunaan Sistem
        </h1>
        <p class="text-muted mb-0">Ringkasan langkah penggunaan aplikasi Frozeria</p>
    </div>
</div>

<div class="row g-4">
    {{-- Langkah dasar untuk menambah barang baru --}}
    <div class="col-lg-12">
        <div class="bg-body-secondary border rounded-3 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Cara menambah barang baru</h5>
            <ol class="mb-0 ps-3">
                <li>Buka halaman Dashboard, klik tombol + Tambah Barang di kanan atas.</li>
                <li>Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</li>
                <li>Klik Simpan Barang. Barang akan muncul di daftar dashboard.</li>
            </ol>
        </div>
    </div>

    {{-- Langkah untuk memperbarui stok barang --}}
    <div class="col-lg-12">
        <div class="bg-body-secondary border rounded-3 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Cara update stok barang masuk</h5>
            <ol class="mb-0 ps-3">
                <li>Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</li>
                <li>Klik tombol Edit pada baris barang tersebut.</li>
                <li>Ubah nilai Jumlah stok sesuai kondisi saat ini, lalu klik Simpan Barang.</li>
            </ol>
        </div>
    </div>

    {{-- Penjelasan pengelolaan kategori barang --}}
    <div class="col-lg-12">
        <div class="bg-body-secondary border rounded-3 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Cara mengelola kategori</h5>
            <ol class="mb-0 ps-3">
                <li>Buka halaman Kategori dari navigasi atas.</li>
                <li>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</li>
                <li>Menghapus kategori tidak akan menghapus barang - barang akan menjadi tidak berkategori.</li>
            </ol>
        </div>
    </div>

    {{-- Informasi tentang format satuan yang bisa dipakai --}}
    <div class="col-lg-12">
        <div class="bg-body-secondary border rounded-3 p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Satuan barang</h5>
            <p class="mb-0">Satuan barang diisi bebas sesuai kebutuhan - misalnya: pcs, pack, box, kg, liter, dan lain-lain.</p>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3">
            {{-- Data identitas pembuat aplikasi --}}
            <div class="card-header bg-light py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-badge me-2"></i> Informasi Detail
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nama :</strong> Larasati Puspita Candra Dewi</p>
                        <p class="mb-2"><strong>NIM :</strong> 2241720104</p>
                        <p class="mb-2"><strong>Kelas :</strong> TI-4B</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Alamat :</strong> Jl Dewandaru No 99</p>
                        <p class="mb-2"><strong>Nomor Telepon :</strong> 081334654455</p>
                        <p class="mb-2"><strong>Email :</strong> larasati.puspita1101@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
