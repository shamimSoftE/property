<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\CashTransaction;
use App\Models\House;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CashTransactionController extends Controller
{

    public function index(Request $request)
    {
        $pageTitle = 'Cash Transaction';
        $query = CashTransaction::with('transaction', 'account', 'house')->orderBy('created_at', 'desc');

        if ($request->filled('house_id')) {
            $query->where('house_id', $request->house_id);
        }

        $transactions = $query->paginate(20);

        $houses = House::all(); // for filter dropdown

        return view('cash-transaction.index', compact('pageTitle', 'transactions', 'houses'));
    }


    public function create()
    {
        // Fetch the latest transaction
        $latestTransaction = CashTransaction::latest('id')->first();
        $transactionId = 'TR00001'; // Default ID
        if ($latestTransaction) {
            // Extract the numeric part of the last ID and increment
            $newIdNumber = intval(substr($latestTransaction->cash_tran_id, 2)) + 1;
            // Generate the new transaction ID with leading zeros
            $transactionId = 'TR' . str_pad($newIdNumber, 5, '0', STR_PAD_LEFT);
        }
        // Retrieve data for the view
        $pageTitle = 'Add CashTransaction';
        $bankaccounts = BankAccount::orderBy('id', 'desc')->get();
        $transactions = Transaction::orderBy('id', 'desc')->get();
        $house = House::orderBy('id', 'desc')->get();
        // Pass data to the view
        return view('cash-transaction.create', compact('pageTitle', 'bankaccounts', 'transactions', 'transactionId', 'house'));
    }


    public function edit($id)
    {
        $pageTitle = 'Update';
        $latestTransaction = CashTransaction::latest('id')->first();
        $transactionId = 'TR00001'; // Default ID
        if ($latestTransaction) {
            // Extract the numeric part of the last ID and increment
            $newIdNumber = intval(substr($latestTransaction->cash_tran_id, 2)) + 1;
            // Generate the new transaction ID with leading zeros
            $transactionId = 'TR' . str_pad($newIdNumber, 5, '0', STR_PAD_LEFT);
        }

        $transaction = CashTransaction::findOrFail($id);
        $bankaccounts = BankAccount::orderBy('id', 'desc')->get();
        $transactions = Transaction::orderBy('id', 'desc')->get();
        $house = House::orderBy('id', 'desc')->get();
        return view('cash-transaction.edit', compact('pageTitle', 'transactionId', 'transaction', 'bankaccounts', 'transactions', 'house'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'cash_tran_id' => 'required|string'
        ]);

        $transaction = new CashTransaction();
        $transaction->cash_tran_id = $request->cash_tran_id;
        $transaction->date_time = $request->date_time;
        $transaction->transaction_type = $request->transaction_type;
        $transaction->transaction_by = $request->transaction_by;
        $transaction->account_id = $request->account_id;
        $transaction->transaction_id = $request->transaction_id;
        $transaction->house_id = $request->house_id;
        $transaction->amount = $request->amount;
        $transaction->description = $request->description;
        $transaction->save();

        $notify[] = ['success', 'CashTransaction has been created successfully'];
        return redirect()->route('cash.transaction.index')->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'cash_tran_id' => 'required|string'
        ]);

        $transaction = CashTransaction::findOrFail($id);
        $transaction->cash_tran_id = $request->cash_tran_id;
        $transaction->date_time = $request->date_time;
        $transaction->transaction_type = $request->transaction_type;
        $transaction->transaction_by = $request->transaction_by;
        $transaction->account_id = $request->account_id;
        $transaction->transaction_id = $request->transaction_id;
        $transaction->house_id = $request->house_id;
        $transaction->amount = $request->amount;
        $transaction->description = $request->description;
        $transaction->status = $request->status ? 1 : 0;
        $transaction->save();

        $notify[] = ['success', 'CashTransaction has been updated successfully'];
        return redirect()->route('cash.transaction.index')->withNotify($notify);
    }

    public function delete(Request $request)
    {
        $transaction = CashTransaction::findOrFail($request->id);
        $transaction->delete();

        $notify[] = ['success', 'CashTransaction has been deleted'];
        return back()->withNotify($notify);
    }
}
