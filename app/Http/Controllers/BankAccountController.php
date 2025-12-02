<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BankAccountController extends Controller
{
    public function index(){
        $pageTitle = 'Categories';
        $bankaccounts = BankAccount::orderBy('id','desc')->paginate(20);
        return view('bank-account.index',compact('pageTitle','bankaccounts'));
    }

    public function create(){
        $pageTitle = 'Add Bank Account';
        return view('bank-account.create',compact('pageTitle'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $bankaccount = BankAccount::findOrFail($id);
        return view('bank-account.edit',compact('pageTitle','bankaccount'));

    }

    public function store(Request $request){

        $request->validate([
            'account_name' => 'required|string'
        ]);

        $bankaccount = new BankAccount();
        $bankaccount->account_name = $request->account_name;
        $bankaccount->account_number = $request->account_number;
        $bankaccount->account_type = $request->account_type;
        $bankaccount->bank_name = $request->bank_name;
        $bankaccount->branch_name = $request->branch_name;
        $bankaccount->description = $request->description;
        $bankaccount->save();

        $notify[] = ['success', 'Bank Account has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'required|string'
        ]);

        $bankaccount = BankAccount::findOrFail($id);
        $bankaccount->account_name = $request->account_name;
        $bankaccount->account_number = $request->account_number;
        $bankaccount->account_type = $request->account_type;
        $bankaccount->bank_name = $request->bank_name;
        $bankaccount->branch_name = $request->branch_name;
        $bankaccount->description = $request->description;
        $bankaccount->status = $request->status ? 1 : 0;
        $bankaccount->save();
        

        $notify[] = ['success', 'Bank Account has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $bankaccount = BankAccount::findOrFail($request->id);
        $bankaccount->delete();

        $notify[] = ['success', 'Bank Account has been deleted'];
        return back()->withNotify($notify);
    }
}
