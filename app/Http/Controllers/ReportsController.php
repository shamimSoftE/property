<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientPayment;
use App\Models\House;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportsController extends Controller
{

    public function customerLedger(Request $request)
    {
        $pageTitle = 'Client Ledger';

        $clientId = $request->client_id;

        $clients = Client::where('status', 1)->get();
        $houses = House::where('status', 1)->get();
        $client = Client::where('id', $clientId)->where('status', 1)->first();

        $reports = ClientPayment::with(['transaction', 'account'])
            ->where('client_id', $clientId)
            ->where('status', 1)
            ->orderBy('created_at', 'asc')
            ->get();

        // Get client advance if available (before form date)
        $advance = ClientPayment::where('client_id', $clientId)
            ->where('status', 1)
            ->where('created_at')
            ->get()
            ->sum(function ($item) {
                return $item->transaction_type === 'cash-in' ? $item->amount : -$item->amount;
            });

        return view('reports.customer-ledger', compact('pageTitle', 'clients', 'client', 'reports', 'advance', 'houses'));
    }

    public function getClientsByHouse($houseId)
    {
        $clients = Client::where('status', 1)
            ->whereIn('id', function ($query) use ($houseId) {
                $query->select('client_id')
                    ->from('flats')
                    ->where('house_id', $houseId)
                    ->where('status', 1);
            })
            ->get();
        return response()->json($clients);
    }

    public function customerLedgerDestroy($id)
    {

        $payment = ClientPayment::find($id);
        $payment->update(['status' => 0]); // Soft delete
        // $payment->delete(); // Uncomment this line if you want to hard delete

        return redirect(route('reports.customer.ledger'))
            ->with('success', 'Payments deleted successfully');
    }



    public function paymentDelete(Request $request)
    {
        $formDate = Carbon::parse($request->form_date)->startOfDay();
        $toDate = Carbon::parse($request->to_date)->endOfDay();

        $payments = ClientPayment::whereBetween('created_at', [$formDate, $toDate])
            ->where('status', 1)
            ->get();

        foreach ($payments as $payment) {
            $payment->delete(); // 🧨 Now it deletes
        }

        return redirect(route('reports.customer.ledger'))
            ->with('success', 'Payments deleted successfully');
    }

    public function houseLedger(Request $request)
    {
        $pageTitle = 'House Ledger';
        $query = ClientPayment::with('account')->orderBy('created_at', 'desc');

        if ($request->filled('house_id')) {
            $query->where('house_id', $request->house_id);
        }

        $transactions = $query->get();

        $houses = House::all();

        return view('reports.house-ledger', compact('pageTitle', 'transactions', 'houses'));
    }
}
