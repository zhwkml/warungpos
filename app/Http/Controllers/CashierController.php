<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Str;

class CashierController extends Controller
{
    public function index()
    {
        $products = Product::all();

    $cart = session()->get('cart', []);

        return view('cashier.index', compact(
            'products',
            'cart'

    ));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])){

            $cart[$id]['qty']++;

        } else {

            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect('/cashier');
    }

    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('cashier.cart', compact('cart'));
    }

    public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect('/cashier');
    }

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    $payment = $request->payment;
    $change = $payment - $total;

    $invoice = 'INV-' . time();
    $transaction = Transaction::create([
    'invoice_number' => $invoice,
    'total_price' => $total,
    'payment_method' => $request->payment_method,
    'payment' => $total,
    'change' => 0
]);

    foreach ($cart as $id => $item) {

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $id,
            'qty' => $item['qty'],
            'price' => $item['price'],
            'subtotal' => $item['price'] * $item['qty']
        ]);

        
    }

    session()->forget('cart');

return redirect('/receipt/'.$transaction->id);
}

public function removeCart($id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])){
        unset($cart[$id]);
    }

    session()->put('cart', $cart);

    return redirect('/cashier');
}

public function increaseQty($id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])){
        $cart[$id]['qty']++;
    }

    session()->put('cart', $cart);

    return redirect('/cashier');
}

public function decreaseQty($id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])){

        $cart[$id]['qty']--;

        if($cart[$id]['qty'] <= 0){
            unset($cart[$id]);
        }
    }

    session()->put('cart', $cart);

    return redirect('/cashier');
}
public function receipt($id)
{
    $transaction = Transaction::with('details.product')
                    ->findOrFail($id);

    return view('cashier.receipt',
        compact('transaction'));
}

public function transactions(Request $request)
{
    $search = $request->search;

    $transactions = Transaction::query();

    if ($search) {

        $transactions->where(function($query) use ($search){

            $query->where(
                    'invoice_number',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'payment_method',
                    'like',
                    "%{$search}%"
                );

        });

    }

    $transactions = $transactions
                        ->latest()
                        ->paginate(10)
                        ->withQueryString();

    return view(
        'cashier.transactions',
        compact('transactions')
    );
}

public function destroyTransaction(Transaction $transaction)
{
    $transaction->delete();

    return back();
}

public function showTransaction(Transaction $transaction)
{
    $transaction->load('details.product');

    return view(
        'cashier.show',
        compact('transaction')
    );
}
}