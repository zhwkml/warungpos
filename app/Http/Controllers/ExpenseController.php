<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->get();

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        Expense::create([
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date
        ]);

        return redirect('/expenses');
    }

    public function edit(Expense $expense)
{
    return view('expenses.edit',
        compact('expense'));
}

    public function update(Request $request,
                       Expense $expense)
{
    $expense->update([

        'description' => $request->description,
        'amount' => $request->amount,
        'date' => $request->date

    ]);

    return redirect('/expenses');
}

    public function destroy(Expense $expense)
{
    $expense->delete();

    return redirect('/expenses');
}
}