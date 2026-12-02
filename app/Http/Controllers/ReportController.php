<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $payments = Payment::with(['order.table', 'order.items.menu', 'cashier'])
            ->where('payment_status', 'lunas')
            ->whereDate('paid_at', '>=', $startDate)
            ->whereDate('paid_at', '<=', $endDate)
            ->latest('paid_at')
            ->get();

        $totalRevenue = $payments->sum('amount_due');
        $totalTransactions = $payments->count();

        $cashTotal = $payments->where('payment_method', 'cash')->sum('amount_due');
        $qrisTotal = $payments->whereIn('payment_method', ['qris_dana', 'dana_statis'])->sum('amount_due');

        return view('admin.reports.index', compact(
            'payments',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'cashTotal',
            'qrisTotal'
        ));
    }

    public function print(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $payments = Payment::with(['order.table', 'cashier'])
            ->where('payment_status', 'lunas')
            ->whereDate('paid_at', '>=', $startDate)
            ->whereDate('paid_at', '<=', $endDate)
            ->latest('paid_at')
            ->get();

        $totalRevenue = $payments->sum('amount_due');
        $totalTransactions = $payments->count();

        return view('admin.reports.print', compact(
            'payments',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions'
        ));
    }
}