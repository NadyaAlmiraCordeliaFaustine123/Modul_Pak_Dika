<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;

class TransactionController extends Controller
{
    // List semua transaksi
    public function index()
    {
        return Transaction::with(['user', 'item'])->get();
    }

    // Buat transaksi baru (pinjam)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
            'borrow_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date'
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($item->stock < 1) {
            return response()->json([
                'error' => 'Stok barang tidak cukup'
            ], 400);
        }

        // Kurangi stok barang
        $item->decrement('stock', 1);

        $transaction = Transaction::create([
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date
        ]);

        return response()->json($transaction, 201);
    }

    // Update transaksi (misal kembalikan barang)
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'return_date' => 'required|date|after_or_equal:borrow_date'
        ]);

        // Set return date
        $transaction->return_date = $request->return_date;
        $transaction->save();

        // Tambah kembali stok barang
        $item = $transaction->item;
        $item->increment('stock', 1);

        return response()->json($transaction);
    }

    // Tampilkan 1 transaksi
    public function show($id)
    {
        return Transaction::with(['user', 'item'])->findOrFail($id);
    }

    // Hapus transaksi
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        // Jika barang belum dikembalikan, tambahkan stok kembali
        if (!$transaction->return_date) {
            $transaction->item->increment('stock', 1);
        }

        $transaction->delete();

        return response()->json([
            'message' => 'Transaction deleted'
        ]);
    }
}