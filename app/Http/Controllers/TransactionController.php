<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index(){
        $pageTitle = 'Categories';
        $transactions = Transaction::orderBy('created_at','desc')->paginate(20);
        return view('transaction.index',compact('pageTitle','transactions'));
    }

    public function create(){
        $pageTitle = 'Add Transaction';
        return view('transaction.create',compact('pageTitle'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $transaction = Transaction::findOrFail($id);
        return view('transaction.edit',compact('pageTitle','transaction'));

    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string'
        ]);

        $transaction = new Transaction();
        $transaction->title = $request->title;
        $transaction->slug = Str::slug($request->title);
        $transaction->description = $request->description;
        $transaction->save();

        $notify[] = ['success', 'Transaction has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'required|string'
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->title = $request->title;
        $transaction->slug = Str::slug($request->title);
        $transaction->description = $request->description;
        $transaction->status = $request->status ? 1 : 0;
        $transaction->save();
        

        $notify[] = ['success', 'Transaction has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $transaction = Transaction::findOrFail($request->id);
        $transaction->delete();

        $notify[] = ['success', 'Transaction has been deleted'];
        return back()->withNotify($notify);
    }
}
