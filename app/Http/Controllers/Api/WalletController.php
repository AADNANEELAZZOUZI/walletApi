<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;

class WalletController extends Controller
{
    public function index()
    {
        return auth()->user()->wallets();
    }

    public function show($id)
    {
        $wallet = Wallet::with('transactions')->findOrFail($id);
        return $wallet;
    }

    




    public function store(Request $request)
    {
        $wallet = Wallet::create([
            'user_id' => $request->user_id,
            'currency' => $request->currency
        ]);
        return response()->json($wallet, 201);
    }
}
