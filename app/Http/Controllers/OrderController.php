<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // Menampilkan Dashboard / Menu untuk Pelanggan berdasarkan Meja
    public function showMenu($token)
    {
        $table = Table::where('qr_token', $token)->firstOrFail();

        // Ambil data menu yang tersedia dan kategori
        $menus = Menu::with('category')->where('is_available', true)->get();
        $categories = Category::all();

        // Ambil pesanan aktif hari ini di meja tersebut
        $activeOrders = Order::with('items.menu')
            ->where('table_id', $table->id)
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        return view('customer.menu', compact('table', 'categories', 'menus', 'activeOrders'));
    }

    // Menambah menu ke keranjang belanja (Cadangan jika menggunakan session)
    public function addToCart(Request $request, $token)
    {
        $table = Table::where('qr_token', $token)->firstOrFail();
        $menu = Menu::findOrFail($request->menu_id);

        if (!$menu->is_available) {
            return back()->with('error', 'Maaf, menu ini sedang habis.');
        }

        $cartKey = 'cart_' . $token;
        $cart = session()->get($cartKey, []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += 1;
        } else {
            $cart[$menu->id] = [
                'name'     => $menu->name,
                'price'    => $menu->price,
                'quantity' => 1,
                'image'    => $menu->image,
            ];
        }

        session()->put($cartKey, $cart);
        return back()->with('success', $menu->name . ' berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah menu (+ atau -) di keranjang
    public function updateCart(Request $request, $token)
    {
        $cartKey = 'cart_' . $token;
        $cart = session()->get($cartKey, []);

        if (isset($cart[$request->menu_id])) {
            if ($request->action === 'plus') {
                $cart[$request->menu_id]['quantity'] += 1;
            } elseif ($request->action === 'minus') {
                $cart[$request->menu_id]['quantity'] -= 1;
                if ($cart[$request->menu_id]['quantity'] <= 0) {
                    unset($cart[$request->menu_id]);
                }
            }
        }

        session()->put($cartKey, $cart);
        return back();
    }

    // Memproses pesanan dari JSON cart_items (customer/menu.blade.php)
    public function checkout(Request $request, $token)
    {
        $table = Table::where('qr_token', $token)->firstOrFail();

        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'payment_method' => 'required|in:cash,dana_statis,qris_dana',
            'notes'          => 'nullable|string',
            'cart_items'     => 'required|string',
        ], [
            'customer_name.required'  => 'Nama pemesan wajib diisi.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'cart_items.required'     => 'Keranjang pesanan masih kosong.',
        ]);

        // Decode JSON dari hidden input #cartItemsInput
        $rawCart = json_decode($request->cart_items, true);

        if (!is_array($rawCart) || empty($rawCart)) {
            return back()->with('error', 'Keranjang pesanan masih kosong atau format tidak valid.');
        }

        // Validasi ulang menu dan hitung total langsung dari database
        $validatedItems = [];
        $totalPrice = 0;

        foreach ($rawCart as $item) {
            $menuId = $item['id'] ?? null;
            $qty    = isset($item['qty']) ? (int) $item['qty'] : (int) ($item['quantity'] ?? 0);

            if (!$menuId || $qty <= 0) {
                continue;
            }

            $menu = Menu::find($menuId);
            if (!$menu || !$menu->is_available) {
                continue;
            }

            $subtotal = $menu->price * $qty;
            $totalPrice += $subtotal;

            $validatedItems[] = [
                'menu_id'    => $menu->id,
                'quantity'   => $qty,
                'unit_price' => $menu->price,
                'subtotal'   => $subtotal,
            ];
        }

        if (empty($validatedItems)) {
            return back()->with('error', 'Tidak ada menu valid di dalam keranjang.');
        }

        $invoiceNumber = 'XOXO-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $order = DB::transaction(function () use ($table, $invoiceNumber, $request, $totalPrice, $validatedItems) {
            // 1. Buat Order Baru
            $newOrder = Order::create([
                'table_id'       => $table->id,
                'invoice_number' => $invoiceNumber,
                'customer_name'  => $request->customer_name,
                'total_price'    => $totalPrice,
                'payment_method' => $request->payment_method,
                'status'         => 'menunggu_pembayaran',
                'notes'          => $request->notes,
            ]);

            // 2. Simpan rincian item ke tabel order_items
            foreach ($validatedItems as $vItem) {
                OrderItem::create([
                    'order_id'   => $newOrder->id,
                    'menu_id'    => $vItem['menu_id'],
                    'quantity'   => $vItem['quantity'],
                    'unit_price' => $vItem['unit_price'],
                    'subtotal'   => $vItem['subtotal'],
                ]);
            }

            // 3. Ubah status meja menjadi terisi
            $table->update(['status' => 'terisi']);

            return $newOrder;
        });

        return redirect()->route('customer.order.status', $order->invoice_number)
            ->with('success', 'Pesanan berhasil dikirim! Silakan selesaikan pembayaran.');
    }

    // Menampilkan status pesanan & petunjuk pembayaran
    public function orderStatus($invoice)
    {
        $order = Order::with(['table', 'items.menu'])->where('invoice_number', $invoice)->firstOrFail();
        return view('customer.status', compact('order'));
    }

    // Pelanggan mengunggah bukti transfer DANA statis
    public function uploadProof(Request $request, $invoice)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:3072'
        ], [
            'payment_proof.required' => 'Pilih gambar bukti transfer terlebih dahulu.',
            'payment_proof.image'    => 'Berkas harus berupa gambar.',
            'payment_proof.max'      => 'Ukuran foto maksimal 3MB.',
        ]);

        $order = Order::where('invoice_number', $invoice)->firstOrFail();

        if ($request->hasFile('payment_proof')) {
            if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
                Storage::disk('public')->delete($order->payment_proof);
            }

            $path = $request->file('payment_proof')->store('proofs', 'public');

            $order->update([
                'payment_proof' => $path,
                'status'        => 'menunggu_verifikasi'
            ]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kasir sedang memverifikasi pesananmu.');
    }
}