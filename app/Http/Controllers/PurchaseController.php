<?php

namespace App\Http\Controllers;

use App\Models\Purchase;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['user', 'products'])
            ->orderByDesc('purchase_time')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $purchases
        ]);
    }

    public function show(int $id)
    {
        $purchase = Purchase::with(['user', 'products'])
            ->find($id);

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $purchase
        ]);
    }
}