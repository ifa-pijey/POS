<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transactions.index');
    }

    public function getData()
    {
        $transactions = Transaction::with(['cash', 'category'])
            ->orderBy('date', 'desc')
            ->get();

        $data = $transactions->map(function ($t) {
            return [
                'id' => $t->id,
                'date' => $t->date ? $t->date->format('Y-m-d') : '-',
                'name' => $t->name ?? '-',
                'category' => $t->category ? $t->category->name : '-',
                'cash' => $t->cash ? $t->cash->name : '-',
                'amount' => number_format($t->amount, 0, ',', '.'),
                'description' => $t->description ?? '-',
                'created_at' => $t->created_at ? $t->created_at->format('Y-m-d H:i') : '-',
            ];
        });

        return response()->json(['data' => $data]);
    }
}
