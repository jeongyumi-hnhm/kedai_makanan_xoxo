@extends('layouts.main')

@section('title', 'Kelola Meja & QR Code')
@section('page-title', 'Daftar Meja & QR Pemesanan')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Meja Baru -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-plus-circle text-danger me-2"></i>Tambah Meja Baru</h6>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show small" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.tables.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor / Nama Meja</label>
                        <input type="text" name="table_number" class="form-control rounded-3 @error('table_number') is-invalid @enderror" placeholder="Contoh: 06, 07, VIP-1" required>
                        @error('table_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-brand w-100 py-2 fw-medium">Simpan & Generate QR</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Meja & Link Akses -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No. Meja</th>
                                <th>Status</th>
                                <th>Tautan Pelanggan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tables as $table)
                                <tr>
                                    <td class="ps-4">
                                        <div class="badge bg-light text-dark border px-3 py-2 fs-6 fw-bold">
                                            Meja {{ $table->table_number }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $table->status === 'kosong' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill">
                                            ● {{ ucfirst($table->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('customer.menu', $table->qr_token) }}" target="_blank" class="small text-decoration-none">
                                            Buka Halaman Pesan <i class="bi bi-box-arrow-up-right ms-1"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <!-- Tombol Cetak Kartu Meja -->
                                            <a href="{{ route('admin.tables.print', $table->id) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-3" title="Cetak QR Meja">
                                                <i class="bi bi-printer"></i>
                                            </a>

                                            <!-- Tombol Reset Status Meja -->
                                            @if($table->status === 'terisi')
                                                <form action="{{ route('admin.tables.reset', $table->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-warning rounded-3" title="Kosongkan Meja">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Hapus Meja -->
                                            <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Hapus meja {{ $table->table_number }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Meja">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">
                                        Belum ada data meja.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection