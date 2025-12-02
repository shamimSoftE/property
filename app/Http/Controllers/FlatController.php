<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Flat;
use App\Models\House;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class FlatController extends Controller
{
    public function index()
    {
        $pageTitle = 'Flat';
        $flats = Flat::where('status', 1)->orderBy('id', 'desc')->paginate(20);
        return view('flat.index', compact('pageTitle', 'flats'));
    }

    public function create()
    {
        $pageTitle = 'Add Flat';
        $houses = House::orderBy('id', 'desc')->get();
        return view('flat.create', compact('pageTitle', 'houses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'house_id' => 'required|integer',
            'elc_metter_number' => 'required',
            'amount' => 'required|numeric',
            'service_charge' => 'required|numeric',
        ]);

        $flat = new Flat();
        $flat->house_id = $request->house_id;
        $flat->title = $request->title;
        $flat->slug = Str::slug($request->title);
        $flat->elc_metter_number = $request->elc_metter_number;
        $flat->gas_bill = $request->gas_bill;
        $flat->electricty_bill = $request->electricty_bill;
        $flat->water_bill = $request->water_bill;
        $flat->parking_bill = $request->parking_bill;
        $flat->amount = $request->amount;
        $flat->service_charge = $request->service_charge;
        $flat->description = $request->description;
        $flat->save();

        $notify[] = ['success', 'Flat has been created successfully'];
        return redirect()->route('flat.index')->withNotify($notify);
    }

    public function booking(Request $request)
    {
        $request->validate([
            'flat_id' => 'required|integer',
            'client_id' => 'required|integer',
        ]);

        // Selected flat er client_id update
        $flat = Flat::findOrFail($request->flat_id);
        $flat->client_id = $request->client_id;

        $flat->save();

        $notify[] = ['success', 'Flat has been booked successfully'];
        return redirect()->route('flat.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = 'Update';
        $houses = House::orderBy('id', 'desc')->get();
        $flat = Flat::findOrFail($id);
        return view('flat.edit', compact('pageTitle', 'houses', 'flat'));
    }

    public function update(Request $request, $id)
    {
        $flat = Flat::findOrFail($id);
        // dd($flat);
        if ($request->client_id == null || $request->house_id != null) {
            $request->validate([
                'title' => 'required|string|max:255',
                'house_id' => 'required|integer',
                'elc_metter_number' => 'required',
                'amount' => 'required|numeric',
                'service_charge' => 'required|numeric',
            ]);
            $flat->house_id = $request->house_id;
            $flat->title = $request->title;
            $flat->slug = Str::slug($request->title);
            $flat->elc_metter_number = $request->elc_metter_number;
            $flat->gas_bill = $request->gas_bill;
            $flat->electricty_bill = $request->electricty_bill;
            $flat->water_bill = $request->water_bill;
            $flat->parking_bill = $request->parking_bill;
            $flat->amount = $request->amount;
            $flat->service_charge = $request->service_charge;
            $flat->description = $request->description;
            $flat->status = $request->status ? 1 : 0;
        } else {
            $flat->client_id = $request->client_id;
            $flat->booking_date = Carbon::now();
        }
        $flat->save();


        $notify[] = ['success', 'Flat has been updated successfully'];
        return redirect()->route('flat.index')->withNotify($notify);
    }

    // public function delete(Request $request){
    //     $flat = Flat::findOrFail($request->id);
    //     $flat->delete();

    //     $notify[] = ['success', 'Flat has been deleted'];
    //     return back()->withNotify($notify);
    // }

    public function delete(Request $request)
    {
        $flat = Flat::findOrFail($request->id);

        $hasPayments = DB::table('client_payments')->where('flat_id', $flat->id)->exists();

        if ($hasPayments) {
            $notify[] = ['error', 'This flat has associated payments. Please delete the payments first.'];
            return back()->withNotify($notify);
        }

        $flat->delete();

        $notify[] = ['success', 'Flat has been deleted successfully.'];
        return back()->withNotify($notify);
    }
}
