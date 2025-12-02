<?php

namespace App\Http\Controllers;

use App\Models\ClientPayment;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function paymentInvoice($id)
    {
        $pageTitle = 'Print';

        $payment = ClientPayment::with('flat','flat.house','client','month')->where('id',$id)->first();
        return view('payment.invoice', compact('pageTitle','payment'));
    }

}
