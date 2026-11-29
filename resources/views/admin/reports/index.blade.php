@extends('layouts.main')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Rekapitulasi Penjualan Kedai XOXO')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control rounded-3" value="{{ $startDate }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control rounded-3" value="{{ $endDate }}" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand w-100 py-2">
                    <i class="bi bi-filter me-1"></i> Terapkan Filter
                </button>
                <a href="{{ route('admin.reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-outline-dark px-3 py-2">
                    <i class="bi bi-printer"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-success-subtle text-success">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Total Pendapatan</small>
                <h4 class="mb-0 fw-bold mt-1 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-primary-subtle text-primary">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Total Transaksi</small>
                <h4 class="mb-0 fw-bold mt-1 text-primary">{{ $totalTransactions }} Transaksi</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-warning-subtle text-warning">
                <i class="bi bi-pie-chart"></i>
            </div>
            <div>
                <small class="text-muted fw-semibold">Metode Bayar</small>
                <div class="small mt-1">
                    <span>Cash: <strong>Rp {{ number_format($cashTotal, 0, ',', '.') }}</strong></span> | 
                    <span>QRIS: <strong>Rp {{ number_format($qrisTotal, 0, ',', '.') }}</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2 text-danger"></i>Rincian Transaksi Selesai</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Invoice</th>
                        <th>Waktu Bayar</th>
                        <th>Meja</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td class="ps-4"><strong>{{ $pay->order->invoice_number }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($pay->paid_at)->format('d/m/Y H:i') }}</td>
                            <td>Meja {{ $pay->order->table->table_number ?? '-' }}</td>
                            <td>{{ $pay->order->customer_name }}</td>
                            <td>
                                <span class="badge {{ $pay->payment_method === 'cash' ? 'bg-secondary' : 'bg-danger' }}">
                                    {{ strtoupper(str_replace('_', ' ', $pay->payment_method)) }}
                                </span>
                            </td>
                            <td><strong class="text-danger">Rp {{ number_format($pay->amount_due, 0, ',', '.') }}</strong></td>
                            <td>{{ $pay->cashier->name ?? 'Kasir XOXO' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">
                                Tidak ada data transaksi pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection