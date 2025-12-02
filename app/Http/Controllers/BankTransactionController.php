<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BankTransactionController extends Controller
{
    public function index(){
        $pageTitle = 'Categories';
        $transactions = BankTransaction::with('transaction')->orderBy('created_at','desc')->paginate(20);
        return view('bank-transaction.index',compact('pageTitle','transactions'));
    }

    public function create(){
        $pageTitle = 'Add BankTransaction';
        $bankaccounts = BankAccount::orderBy('id','desc')->get();
        $transactions = Transaction::orderBy('id','desc')->get();
        return view('bank-transaction.create',compact('pageTitle','bankaccounts','transactions'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $transaction = BankTransaction::findOrFail($id);
        return view('bank-transaction.edit',compact('pageTitle','transaction'));

    }

    public function store(Request $request){

        $request->validate([
            'bank_tran_id' => 'required|string'
        ]);

        $transaction = new BankTransaction();
        $transaction->bank_tran_id = $request->bank_tran_id;
        $transaction->date_time = $request->date_time;
        $transaction->transaction_type = $request->transaction_type;
        $transaction->transaction_id = $request->transaction_id;
        $transaction->amount = $request->amount;
        $transaction->description = $request->description;
        $transaction->save();

        $notify[] = ['success', 'Bank Transaction has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'bank_tran_id' => 'required|string'
        ]);

        $transaction = BankTransaction::findOrFail($id);
        $transaction->bank_tran_id = $request->bank_tran_id;
        $transaction->date_time = $request->date_time;
        $transaction->transaction_type = $request->transaction_type;
        $transaction->transaction_id = $request->transaction_id;
        $transaction->amount = $request->amount;
        $transaction->description = $request->description;
        $transaction->status = $request->status ? 1 : 0;
        $transaction->save();
        

        $notify[] = ['success', 'Bank Transaction has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $transaction = BankTransaction::findOrFail($request->id);
        $transaction->delete();

        $notify[] = ['success', 'Bank Transaction has been deleted'];
        return back()->withNotify($notify);
    }
}
