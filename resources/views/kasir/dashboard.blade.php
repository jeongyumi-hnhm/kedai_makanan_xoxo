@extends('layouts.main')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Monitor Antrean & Pembayaran')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Antrean Pesanan Pelanggan -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-bell-fill text-warning me-2"></i>Pesanan Masuk</h6>
                <span class="badge bg-danger rounded-pill px-3">{{ $orders->count() }} Antrean</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Invoice / Meja</th>
                                <th>Pelanggan</th>
                                <th>Item Pesanan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="ps-4">
                                        <strong class="text-dark d-block">{{ $order->invoice_number }}</strong>
                                        <span class="badge bg-light text-secondary border">Meja {{ $order->table->table_number ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold">{{ $order->customer_name }}</span>
                                        @if($order->notes)
                                            <small class="text-muted d-block fst-italic">"{{ $order->notes }}"</small>
                                        @endif
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0 small text-secondary">
                                            @foreach($order->items as $item)
                                                <li>{{ $item->quantity }}x {{ $item->menu->name ?? 'Menu' }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <strong class="text-danger">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($order->status === 'menunggu_pembayaran')
                                            <span class="badge bg-warning-subtle text-warning">Belum Bayar</span>
                                        @elseif($order->status === 'menunggu_verifikasi')
                                            <span class="badge bg-info-subtle text-info">Verifikasi QRIS</span>
                                        @elseif($order->status === 'diproses')
                                            <span class="badge bg-primary-subtle text-primary">Diproses Dapur</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']))
                                            <!-- Tombol Buka Modal Kasir Bayar -->
                                            <button type="button" class="btn btn-sm btn-brand px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $order->id }}">
                                                <i class="bi bi-wallet2 me-1"></i> Bayar
                                            </button>

                                            <!-- Modal Pembayaran Kasir -->
                                            <div class="modal fade" id="paymentModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content rounded-4 border-0 text-start">
                                                        <div class="modal-header border-0 pb-0">
                                                            <h5 class="fw-bold mb-0">Pembayaran: {{ $order->invoice_number }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form action="{{ route('kasir.order.pay', $order->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <div class="bg-light p-3 rounded-3 mb-3">
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <span class="text-muted small">Total Tagihan</span>
                                                                        <strong class="text-danger fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between small text-secondary">
                                                                        <span>Meja: {{ $order->table->table_number ?? '-' }}</span>
                                                                        <span>Pemesan: {{ $order->customer_name }}</span>
                                                                    </div>
                                                                </div>

                                                                @if($order->payment_proof)
                                                                    <div class="mb-3 text-center">
                                                                        <label class="form-label small fw-semibold d-block text-start">Bukti Transfer Pelanggan:</label>
                                                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                                                            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Bayar" class="img-fluid rounded-3 border" style="max-height: 180px;">
                                                                        </a>
                                                                    </div>
                                                                @endif

                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-semibold">Pilih Metode Pembayaran</label>
                                                                    <select name="payment_method" class="form-select rounded-3" required>
                                                                        <option value="cash" {{ $order->payment_method === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                                                                        <option value="qris_dana" {{ in_array($order->payment_method, ['dana_statis', 'qris_dana']) ? 'selected' : '' }}>QRIS DANA Statis</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-semibold">Nominal Diterima (Rp)</label>
                                                                    <input type="number" name="amount_paid" class="form-control rounded-3" min="{{ $order->total_price }}" value="{{ (int)$order->total_price }}" required>
                                                                    <small class="text-muted">Masukkan uang pas atau lebih untuk menghitung kembalian.</small>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer border-0 pt-0">
                                                                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-brand rounded-pill px-4 fw-semibold">Proses & Cetak Struk</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($order->status === 'diproses')
                                            <!-- Tombol Cetak Struk & Tombol Selesai Dapur -->
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="{{ route('kasir.receipt', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-3" title="Cetak Nota">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                                <form action="{{ route('kasir.order.complete', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success rounded-3" title="Tandai Selesai & Kosongkan Meja">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-cup-hot fs-2 d-block mb-2"></i>
                                        Tidak ada pesanan aktif saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Status Meja (Interaktif: Bisa diklik untuk cek pesanan meja & buka menu meja) -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Status Meja Kedai</h6>
                <a href="{{ route('kasir.dashboard') }}" class="btn btn-sm btn-light border rounded-pill">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">Klik kotak meja untuk mengecek pesanan atau memesan atas nama meja tersebut.</p>
                <div class="row g-2">
                    @foreach($tables as $table)
                        @php
                            $activeCount = $table->orders->count();
                            $isOccupied = $activeCount > 0 || $table->status === 'terisi';
                        @endphp
                        <div class="col-6">
                            <button type="button"
                                    class="w-100 border rounded-3 p-3 text-center {{ $isOccupied ? 'bg-danger-subtle border-danger-subtle' : 'bg-light' }}"
                                    style="cursor: pointer; transition: transform 0.15s ease;"
                                    onmouseover="this.style.transform='scale(1.03)'"
                                    onmouseout="this.style.transform='scale(1)'"
                                    data-bs-toggle="modal"
                                    data-bs-target="#tableDetailModal{{ $table->id }}">
                                <h6 class="fw-bold mb-1 {{ $isOccupied ? 'text-danger' : 'text-dark' }}">
                                    Meja {{ $table->table_number }}
                                </h6>
                                <span class="badge {{ $isOccupied ? 'bg-danger text-white' : 'bg-success text-white' }} small">
                                    {{ $isOccupied ? 'Terisi' . ($activeCount > 0 ? " ($activeCount)" : '') : 'Kosong' }}
                                </span>
                            </button>

                            <!-- Modal Detail Meja (Untuk Admin & Kasir) -->
                            <div class="modal fade" id="tableDetailModal{{ $table->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 text-start">
                                        <div class="modal-header border-0 pb-0">
                                            <div>
                                                <h5 class="fw-bold mb-0">Detail Meja {{ $table->table_number }}</h5>
                                                <small class="text-muted">Status saat ini: 
                                                    <strong class="{{ $isOccupied ? 'text-danger' : 'text-success' }}">
                                                        {{ $isOccupied ? 'Terisi' : 'Kosong' }}
                                                    </strong>
                                                </small>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            @if($table->orders->isNotEmpty())
                                                <label class="form-label small fw-bold text-muted">Pesanan Aktif di Meja {{ $table->table_number }}:</label>
                                                <div class="list-group mb-3">
                                                    @foreach($table->orders as $tOrder)
                                                        <div class="list-group-item rounded-3 mb-2 border bg-light">
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <strong class="small text-dark">{{ $tOrder->invoice_number }} ({{ $tOrder->customer_name }})</strong>
                                                                <span class="badge {{ $tOrder->status === 'diproses' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                                                    {{ $tOrder->status === 'diproses' ? 'Diproses Dapur' : 'Belum Bayar' }}
                                                                </span>
                                                            </div>
                                                            <ul class="small text-secondary mb-1 ps-3">
                                                                @foreach($tOrder->items as $tItem)
                                                                    <li>{{ $tItem->quantity }}x {{ $tItem->menu->name ?? 'Menu' }}</li>
                                                                @endforeach
                                                            </ul>
                                                            <div class="text-end fw-bold text-danger small">
                                                                Total: Rp {{ number_format($tOrder->total_price, 0, ',', '.') }}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="text-center py-4 bg-light rounded-3 mb-3">
                                                    <i class="bi bi-check-circle text-success fs-2 d-block mb-1"></i>
                                                    <p class="mb-0 fw-semibold">Meja {{ $table->table_number }} sedang kosong</p>
                                                    <small class="text-muted">Belum ada pesanan aktif di meja ini.</small>
                                                </div>
                                            @endif

                                            @if($table->qr_token)
                                                <a href="{{ url('/pesan/' . $table->qr_token) }}" target="_blank" class="btn btn-brand w-100 rounded-3 fw-semibold">
                                                    <i class="bi bi-cart-plus me-1"></i> Buka Menu & Pesan untuk Meja {{ $table->table_number }}
                                                </a>
                                            @else
                                                <div class="alert alert-warning small mb-0">
                                                    Token QR meja ini belum dibuat. Silakan generate QR di menu <strong>Kelola Meja & QR</strong>.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection