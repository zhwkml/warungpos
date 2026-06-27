<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todaySales = Transaction::whereDate('created_at', $today)
            ->sum('total_price');

        $todayExpenses = Expense::whereDate('date', $today)
            ->sum('amount');

        $todayProfit = $todaySales - $todayExpenses;

        $totalProducts = Product::count();

        $totalTransactions = Transaction::whereDate(
            'created_at',
            $today
        )->count();

        $cashSales = Transaction::whereDate('created_at', $today)
            ->where('payment_method', 'Tunai')
            ->sum('total_price');

        $qrisSales = Transaction::whereDate('created_at', $today)
            ->where('payment_method', 'QRIS')
            ->sum('total_price');

        $latestTransactions = Transaction::latest()
            ->take(10)
            ->get();

        
        $bestProducts = TransactionDetail::select(
                'product_id',
                DB::raw('SUM(qty) as total_sold')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

            

            $chartLabels = [];
            $chartData = [];

            for ($i = 6; $i >= 0; $i--) {

                $date = Carbon::now()->subDays($i);

                $chartLabels[] = $date->format('d M');

                $chartData[] = Transaction::whereDate(
                    'created_at',
                    $date->format('Y-m-d')
                )->sum('total_price');
            }

        return view('dashboard', compact(
            'todaySales',
            'todayExpenses',
            'todayProfit',
            'totalProducts',
            'totalTransactions',
            'cashSales',
            'qrisSales',
            'latestTransactions',
            'bestProducts',
            'chartLabels',
            'chartData'
        ));

        
    }
}