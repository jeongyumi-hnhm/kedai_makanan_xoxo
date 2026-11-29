<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashierController extends Controller
{
    // Dashboard Kasir: menampilkan semua antrean pesanan aktif & status seluruh meja
 public function index()
{
    $activeStatuses = ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'];

    $orders = Order::with(['table', 'items.menu'])
        ->whereIn('status', $activeStatuses)
        ->latest()
        ->get();

    // Ambil semua meja beserta pesanan aktifnya
    $tables = Table::with(['orders' => function ($query) use ($activeStatuses) {
        $query->with('items.menu')->whereIn('status', $activeStatuses)->latest();
    }])->orderBy('table_number', 'asc')->get()->map(function ($table) {
        $expectedStatus = $table->orders->isNotEmpty() ? 'terisi' : 'kosong';

        if ($table->status !== $expectedStatus) {
            $table->update(['status' => $expectedStatus]);
        }

        return $table;
    });

    return view('kasir.dashboard', compact('orders', 'tables'));
}

    // Proses Konfirmasi Pembayaran (Tunai atau DANA Statis / QRIS DANA)
    public function processPayment(Request $request, $orderId)
    {
        $order = Order::with('table')->findOrFail($orderId);

        $request->validate([
            'payment_method' => 'required|in:cash,dana_statis,qris_dana',
            'amount_paid'    => 'required|numeric|min:' . $order->total_price,
        ], [
            'payment_method.required' => 'Pilih metode pembayaran.',
            'amount_paid.required'    => 'Nominal yang dibayar harus diisi.',
            'amount_paid.min'         => 'Nominal pembayaran kurang dari total tagihan.',
        ]);

        $amountPaid = $request->amount_paid;
        $change = $amountPaid - $order->total_price;

        // Buat atau perbarui pencatatan pembayaran
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id'        => Auth::id(),
                'payment_method' => $request->payment_method,
                'amount_due'     => $order->total_price,
                'amount_paid'    => $amountPaid,
                'change'         => $change,
                'payment_status' => 'lunas',
                'paid_at'        => now(),
            ]
        );

        // Perbarui status pesanan menjadi diproses dapur
        $order->update([
            'status' => 'diproses',
        ]);

        // Pastikan status meja tetap terisi selama pesanan diproses dapur
        if ($order->table) {
            $order->table->update(['status' => 'terisi']);
        }

        return redirect()->route('kasir.receipt', $order->id)->with('success', 'Pembayaran berhasil diproses!');
    }

    // Ubah status pesanan menjadi selesai dan periksa sisa pesanan aktif di meja tersebut
    public function markAsCompleted($orderId)
    {
        $order = Order::with('table')->findOrFail($orderId);
        $order->update(['status' => 'selesai']);

        if ($order->table) {
            $stillHasActiveOrder = Order::where('table_id', $order->table->id)
                ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'])
                ->exists();

            $order->table->update([
                'status' => $stillHasActiveOrder ? 'terisi' : 'kosong',
            ]);
        }

        return back()->with('success', 'Pesanan ' . $order->invoice_number . ' telah selesai.');
    }

    // (Opsional) Pindah / Update Meja Pesanan oleh Kasir jika pelanggan berpindah meja
    public function updateTable(Request $request, $orderId)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
        ]);

        $order = Order::findOrFail($orderId);
        $oldTableId = $order->table_id;

        $order->update([
            'table_id' => $request->table_id,
        ]);

        $activeStatuses = ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'];

        // Update status meja lama
        if ($oldTableId) {
            $oldTableActive = Order::where('table_id', $oldTableId)
                ->whereIn('status', $activeStatuses)
                ->exists();
            Table::where('id', $oldTableId)->update([
                'status' => $oldTableActive ? 'terisi' : 'kosong',
            ]);
        }

        // Update status meja baru menjadi terisi
        Table::where('id', $request->table_id)->update([
            'status' => 'terisi',
        ]);

        return back()->with('success', 'Nomor meja pesanan ' . $order->invoice_number . ' berhasil diperbarui.');
    }

    // Tampilan Nota Struk Pembayaran (Thermal Receipt 58mm/80mm)
    public function printReceipt($orderId)
    {
        $order = Order::with(['table', 'items.menu', 'payment.cashier'])->findOrFail($orderId);
        return view('kasir.receipt', compact('order'));
    }
}