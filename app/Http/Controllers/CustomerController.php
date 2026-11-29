<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        // Ambil menu yang aktif/tersedia
        $menus = Menu::where('is_available', true)->get()->groupBy('kategori');

        return view('customer.index', compact('menus'));
    }
}