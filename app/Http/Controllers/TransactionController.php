<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Supplier;
use App\Http\Requests\TransactionRequest;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        $transactions = Transaction::with('creator', 'product')->paginate(10);

        return view('transactions.index', compact('transactions', 'products', 'suppliers'));
    }

    public function report(Request $request)
    {
        $query = Transaction::with('creator', 'product');

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('supplier_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            });
        }

        $query->orderBy('transaction_date', 'desc');

        $transactions = $query->paginate(10);
        $suppliers = Supplier::all();

        return view('transactions.report', compact('transactions', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TransactionRequest $request)
    {
        $data = $request->validated();
        $product = Product::findOrFail($data['product_id']);
    
        if ($data['quantity'] > $product->stock) {
            return redirect()->route('transactions.index')
                ->with('error', 'Insufficient stock for the product.');
        }
    
        DB::transaction(function () use ($data, $product) {
            $data['total_price'] = $data['quantity'] * $product->price;
            $data['created_by'] = auth()->id();
    
            Transaction::create($data);
            $product->decrement('stock', $data['quantity']);
        });
    
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TransactionRequest $request, $id)
    {
        $data = $request->validated();
        $transaction = Transaction::findOrFail($id);
        $product = Product::findOrFail($data['product_id']);

        if ($data['quantity'] > $product->stock + $transaction->quantity) {
            return redirect()->route('transactions.index')
                ->with('error', 'Insufficient stock for the product.');
        }
        DB::transaction(function () use ($data, $product, $transaction) {
            $product->increment('stock', $transaction->quantity);
            $product->decrement('stock', $data['quantity']);

            $data['total_price'] = $data['quantity'] * $product->price;
            $transaction->update($data);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(auth()->user()->role !== 'admin') {
            return redirect()->route('transactions.index')->with('error', 'Only admin users can delete transaction.');
        }
        $transaction = Transaction::findOrFail($id);
        DB::transaction(function () use ($transaction) {
            $product = Product::findOrFail($transaction->product_id);
            $product->increment('stock', $transaction->quantity);
            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
