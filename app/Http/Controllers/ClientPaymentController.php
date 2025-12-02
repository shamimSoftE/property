<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Client;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ClientPayment;
use App\Models\Month;
use Illuminate\Support\Facades\DB;

class ClientPaymentController extends Controller
{
    public function index()
    {
        $pageTitle = 'Categories';
        $payments = ClientPayment::with('client', 'transaction', 'account')->orderBy('created_at', 'desc')->paginate(20);
        return view('client-payment.index', compact('pageTitle', 'payments'));
    }

    public function create()
    {
        $pageTitle = 'Add Client Payment';
        $bankaccounts = BankAccount::orderBy('id', 'desc')->get();
        $transactions = Transaction::orderBy('id', 'desc')->get();
        $clients = Client::orderBy('id', 'desc')->get();
        $months = Month::where('status', 1)->get();
        return view('client-payment.create', compact('pageTitle', 'bankaccounts', 'transactions', 'clients','months'));
    }

    public function edit($id)
    {
        $pageTitle = 'Update';
        $record = ClientPayment::findOrFail($id);
        $bankaccounts = BankAccount::latest()->get();
        $transactions = Transaction::latest()->get();
        $months = Month::where('status', 1)->get();
        return view('client-payment.edit', compact('pageTitle', 'record', 'bankaccounts', 'transactions', 'months'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'transaction_by' => 'required',
            'month_id' => 'required|exists:months,id',
        ]);

        DB::beginTransaction();
        try {
            $previousPayment = ClientPayment::where('client_id', $request->client_id)->sum('paid_amount');

            $dueAmount = $request->total_amount - ($previousPayment + $request->pay_amount);
            // Create payment record
            $paymentData = [
                'date_time' => Carbon::now()->format('Y-m-d'),
                'transaction_type' => $request->transaction_type,
                'transaction_by' => $request->transaction_by,
                'account_id' => $request->account_id,
                'transaction_id' => $request->transaction_id,
                'house_id' => $request->house_id,
                'flat_id' => $request->flat_id,
                'client_id' => $request->client_id,
                'month_id' => $request->month_id,
                'paid_amount' => $request->pay_amount,
                'due_amount' => $request->due_amount ?? $dueAmount,
                'pay_amount' => $request->pay_amount,
                'description' => $request->description,
                'total_amount' => $request->total_amount ?? 0,
            ];

            $payment = ClientPayment::create($paymentData);
            // Update client's balance if needed
            $client = Client::find($request->client_id);
            if ($client) {
                $client->total_paid += $request->pay_amount;
                $client->due_amount = $request->due_amount ?? $dueAmount;
                $client->save();
            }

            DB::commit();

            $notify[] = ['success', 'Payment created successfully'];
            return redirect()->route('payment.invoice', $payment->id)->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', 'Payment failed: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'transaction_by' => 'required',
            'month_id' => 'required|exists:months,id',
        ]);

        DB::beginTransaction();
        try {
            $payment = ClientPayment::findOrFail($id);
            $previousPayments = ClientPayment::where('client_id', $request->client_id)
                ->where('id', '!=', $id)
                ->sum('paid_amount');

            $totalAmount = $request->total_amount ?? $payment->total_amount;
            $dueAmount = $totalAmount - ($previousPayments + $request->pay_amount);
            $amountDifference = $request->pay_amount - $payment->paid_amount;

            $payment->update([
                'date_time' => Carbon::now()->format('Y-m-d'),
                'transaction_type' => $request->transaction_type,
                'transaction_by' => $request->transaction_by,
                'account_id' => $request->account_id,
                'transaction_id' => $request->transaction_id,
                'house_id' => $request->house_id,
                'flat_id' => $request->flat_id,
                'client_id' => $request->client_id,
                'month_id' => $request->month_id,
                'paid_amount' => $request->pay_amount,
                'due_amount' => $request->due_amount ?? $dueAmount,
                'pay_amount' => $request->pay_amount,
                'description' => $request->description
            ]);

            // Update client's balance
            $client = Client::find($request->client_id);
            if ($client) {
                $client->total_paid += $amountDifference;
                $client->due_amount = $request->due_amount ?? $dueAmount;
                $client->save();
            }

            DB::commit();

            $notify[] = ['success', 'Payment updated successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', 'Update failed: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }


    public function delete(Request $request)
    {
        $payment = ClientPayment::findOrFail($request->id);
        $payment->delete();

        $notify[] = ['success', 'Client Payment has been deleted'];
        return back()->withNotify($notify);
    }
}
