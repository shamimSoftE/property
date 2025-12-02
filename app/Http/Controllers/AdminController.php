<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Client;
use App\Models\ClientPayment;
use App\Models\Flat;
use App\Models\House;
use App\Models\Month;
use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pageTitle = 'Dashboard';
        $houses = House::where('status', 1)->orderBy('id', 'desc')->get();
        return view('dashboard', compact('pageTitle', 'houses'));
    }

    public function flatBooking()
    {
        $pageTitle = 'Flat Booking';
        $houses = House::where('status', 1)->orderBy('id', 'desc')->get();
        $flats = Flat::where('status', 1)->orderBy('id', 'desc')->get();
        $clients = Client::where('status', 1)->orderBy('id', 'desc')->get();
        return view('info.flat_booking', compact('pageTitle', 'houses', 'flats', 'clients'));
    }

    public function getFlatsByHouse($houseId)
    {
        $flats = Flat::where('house_id', $houseId)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($flats);
    }


    public function flatInfo($id)
    {
        $pageTitle = 'Flat Info';

        $bankaccounts = BankAccount::latest()->get();
        $transactions = Transaction::latest()->get();
        $clients = Client::latest()->get();
        $months = Month::where('status', 1)->get();

        $currentMonthId = now()->format('Y-m-01');

        $flats = Flat::with(['house', 'client'])
            ->where('house_id', $id)
            ->where('status', 1)
            ->latest()
            ->get()
            ->map(function ($flat) use ($currentMonthId) {
                // Monthly total rent (expected)
                $flat->total_amount =
                    ($flat->service_charge ?? 0) +
                    ($flat->gas_bill ?? 0) +
                    ($flat->electricty_bill ?? 0) +
                    ($flat->water_bill ?? 0) +
                    ($flat->parking_bill ?? 0) +
                    ($flat->amount ?? 0);

                // ✅ Get latest payment info (latest due of last paid month)
                $latestPayment = ClientPayment::where('client_id', $flat->client_id)
                    ->where('status', 1)
                    ->orderByDesc('month_id') // latest month first
                    ->first();

                $flat->totalPaymentAmount = $latestPayment?->total_amount ?? 0;
                $flat->paidAmount = $latestPayment?->paid_amount ?? 0;
                $flat->otherAmount = $latestPayment?->other_amount ?? 0;
                $flat->dueAmount = $latestPayment?->due_amount ?? 0; // ✅ Latest Due

                // ✅ Current month payment summary
                $paymentThisMonth = ClientPayment::where('client_id', $flat->client_id)
                    ->where('month_id', $currentMonthId)
                    ->where('status', 1)
                    ->sum('paid_amount');

                $flat->paidThisMonth = $paymentThisMonth;
                $flat->dueThisMonth = $flat->total_amount - $paymentThisMonth;

                return $flat;
            });

        return view('info.flat', compact('pageTitle', 'flats', 'bankaccounts', 'transactions', 'clients', 'months'));
    }

    public function clientInfo($id)
    {
        $pageTitle = 'Client Info';
        $clients = Client::where('status', 1)->orderBy('id', 'desc')->get();
        $flat = Flat::where('status', 1)->findOrFail($id);
        $houseId = $flat->house_id;
        $client = Client::where('id', $flat->client_id)->where('status', 1)->first();

        // Get client payments with month info
        $payments = ClientPayment::with('month')
            ->where('flat_id', $flat->id)
            ->where('client_id', $flat->client_id)
            ->get();

        return view('info.client', compact('pageTitle', 'client', 'clients', 'houseId', 'flat', 'payments'));
    }
}
