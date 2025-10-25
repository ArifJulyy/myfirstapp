<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; 

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); 

        $sales = Sale::all();

        $totalSales = $sales->sum('total_penjualan');
        $totalTransactions = $sales->count();
        $averageSale = $sales->avg('total_penjualan');

        $salesPerDay = $sales->groupBy('tanggal')->map(function ($daySales) {
            return [
                'tanggal' => Carbon::parse($daySales->first()->tanggal)->format('d M Y'),
                'total' => $daySales->sum('total_penjualan'),
            ];
        })->values();

        $salesPerBrand = $sales->groupBy('brand')->map(function ($brandSales) {
            return [
                'brand' => $brandSales->first()->brand,
                'total' => $brandSales->sum('total_penjualan'),
            ];
        })->values();

        $salesPerBranch = $sales->groupBy('cabang_penjualan')->map(function ($branchSales) {
            return [
                'cabang_penjualan' => $branchSales->first()->cabang_penjualan,
                'total' => $branchSales->sum('total_penjualan'),
            ];
        })->values();

        return view('dashboard', compact(
            'user',
            'totalSales',
            'totalTransactions',
            'averageSale',
            'salesPerDay',
            'salesPerBrand',
            'salesPerBranch'
        ));
    }
}
