<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        // Filter cepat
        if ($request->period == 'today') {
            $start = Carbon::today()->toDateString();
            $end = Carbon::today()->toDateString();
        }

        if ($request->period == 'week') {
            $start = Carbon::now()
                ->startOfWeek()
                ->toDateString();

            $end = Carbon::now()
                ->endOfWeek()
                ->toDateString();
        }

        if ($request->period == 'month') {
            $start = Carbon::now()
                ->startOfMonth()
                ->toDateString();

            $end = Carbon::now()
                ->endOfMonth()
                ->toDateString();
        }

        $transactions = collect();

        $sales = 0;
        $expenses = 0;
        $profit = 0;

        if ($start && $end) {

            $transactions = Transaction::whereBetween(
                'created_at',
                [
                    $start . ' 00:00:00',
                    $end . ' 23:59:59'
                ]
            )->get();

            $sales = $transactions->sum('total_price');

            $expenses = Expense::whereBetween(
                'date',
                [$start, $end]
            )->sum('amount');

            $profit = $sales - $expenses;
        }

        return view('reports.index', compact(
            'transactions',
            'sales',
            'expenses',
            'profit',
            'start',
            'end'
        ));
    }

    public function pdf(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        // Filter cepat
        if ($request->period == 'today') {
            $start = Carbon::today()->toDateString();
            $end = Carbon::today()->toDateString();
        }

        if ($request->period == 'week') {
            $start = Carbon::now()
                ->startOfWeek()
                ->toDateString();

            $end = Carbon::now()
                ->endOfWeek()
                ->toDateString();
        }

        if ($request->period == 'month') {
            $start = Carbon::now()
                ->startOfMonth()
                ->toDateString();

            $end = Carbon::now()
                ->endOfMonth()
                ->toDateString();
        }

        $transactions = Transaction::whereBetween(
            'created_at',
            [
                $start . ' 00:00:00',
                $end . ' 23:59:59'
            ]
        )->get();

        $sales = $transactions->sum('total_price');

        $expenses = Expense::whereBetween(
            'date',
            [$start, $end]
        )->sum('amount');

        $profit = $sales - $expenses;

        $pdf = Pdf::loadView('reports.pdf', compact(
            'transactions',
            'sales',
            'expenses',
            'profit',
            'start',
            'end'
        ));

        return $pdf->download(
            'laporan-' . $start . '-' . $end . '.pdf'
        );
    }
}