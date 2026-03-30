<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Exception;

class TransactionController extends Controller
{
    public function deposit(Request $request,$id)
{
    $wallet = Wallet::findOrFail($id);

    $wallet->balance += $request->amount;
    $wallet->save();

    Transaction::create([
        'wallet_id'=>$wallet->id,
        'type'=>'deposit',
        'amount'=>$request->amount
    ]);

    return response()->json($wallet);
}





public function withdraw(Request $request,$id)
{
    $wallet = Wallet::findOrFail($id);

    if($wallet->balance < $request->amount){
        return response()->json(['message'=>'Solde insuffisant'],400);
    }

    $wallet->balance -= $request->amount;
    $wallet->save();

    Transaction::create([
        'wallet_id'=>$wallet->id,
        'type'=>'withdraw',
        'amount'=>$request->amount
    ]);

    return response()->json($wallet);
}





public function transfer(Request $request,$id)
{
    DB::transaction(function() use ($request,$id){

        $from = Wallet::findOrFail($id);
        $to = Wallet::findOrFail($request->target_wallet_id);

        if($from->balance < $request->amount){
            throw new Exception("Solde insuffisant");
        }

        $from->balance -= $request->amount;
        $to->balance += $request->amount;

        $from->save();
        $to->save();

        Transaction::create([
            'wallet_id'=>$from->id,
            'type'=>'transfer',
            'amount'=>$request->amount,
            'target_wallet_id'=>$to->id
        ]);
    });

    return response()->json(['message'=>'transfer success']);
}

}
