@extends('layouts.main')

@section('title', 'Dashboard Admin')
@section('page-title', 'Ringkasan Operasional Kedai')

@section('content')
<!-- Kartu Statistik Real-time -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-danger-subtle text-danger">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Pendapatan Hari Ini</small>
                <h4 class="mb-0 fw-bold mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary-subtle text-primary">
                <i class="bi bi-cart-check"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Pesanan Masuk</small>
                <h4 class="mb-0 fw-bold mt-1">{{ $todayOrdersCount }} Pesanan</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success-subtle text-success">
                <i class="bi bi-cup-hot"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Katalog Menu</small>
                <h4 class="mb-0 fw-bold mt-1">{{ $menuCount }} Item</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning-subtle text-warning">
                <i class="bi bi-shop"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Meja Terisi</small>
                <h4 class="mb-0 fw-bold mt-1">{{ $occupiedTablesCount }} / {{ $totalTablesCount }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Hari Ini -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-danger"></i>Aktivitas Transaksi Hari Ini</h6>
        <span class="badge bg-light text-secondary border">Realtime</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Invoice</th>
                        <th>Meja</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="ps-4"><strong>{{ $order->invoice_number }}</strong></td>
                            <td>Meja {{ $order->table->table_number ?? '-' }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td><strong class="text-danger">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($order->status === 'menunggu_pembayaran')
                                    <span class="badge bg-warning-subtle text-warning">Belum Bayar</span>
                                @elseif($order->status === 'diproses')
                                    <span class="badge bg-primary-subtle text-primary">Diproses Dapur</span>
                                @elseif($order->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success">Lunas & Selesai</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                Belum ada transaksi yang tercatat hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection