<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends Controller
{
    // Menampilkan daftar meja dan otomatis mengisi token jika ada meja lama yang tokennya kosong
    public function index()
    {
        $tables = Table::orderBy('table_number', 'asc')->get();

        foreach ($tables as $table) {
            if (empty($table->qr_token)) {
                $table->update([
                    'qr_token' => Str::random(32),
                ]);
            }
        }

        return view('admin.tables.index', compact('tables'));
    }

    // Menambah meja baru dengan token QR otomatis
    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:10|unique:tables,table_number',
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique'   => 'Nomor meja sudah terdaftar.',
        ]);

        Table::create([
            'table_number' => $request->table_number,
            'qr_token'     => Str::random(32),
            'status'       => 'kosong',
        ]);

        return back()->with('success', 'Meja baru berhasil ditambahkan.');
    }

    // Cetak Kartu Meja + QR Code
    public function printQr($id)
    {
        $table = Table::findOrFail($id);

        if (empty($table->qr_token)) {
            $table->update([
                'qr_token' => Str::random(32),
            ]);
        }

        $orderUrl = route('customer.menu', $table->qr_token);
        $qrImage = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($orderUrl);

        return view('admin.tables.print', compact('table', 'orderUrl', 'qrImage'));
    }

    // Generate ulang semua token yang kosong secara massal
    public function generateMissingTokens()
    {
        $tables = Table::whereNull('qr_token')->orWhere('qr_token', '')->get();

        foreach ($tables as $table) {
            $table->update(['qr_token' => Str::random(32)]);
        }

        return back()->with('success', 'Semua token QR meja berhasil diperbarui.');
    }

    // Reset status meja menjadi kosong
    public function resetStatus(Table $table)
    {
        $table->update(['status' => 'kosong']);
        return back()->with('success', 'Status Meja ' . $table->table_number . ' dikembalikan ke Kosong.');
    }

    // Hapus meja
    public function destroy(Table $table)
    {
        $table->delete();
        return back()->with('success', 'Meja berhasil dihapus.');
    }
}