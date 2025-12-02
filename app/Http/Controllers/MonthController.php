<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Month;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class MonthController extends Controller
{
    public function index(){
        $pageTitle = 'Categories';
        $months = Month::orderBy('created_at','desc')->paginate(20);
        return view('month.index',compact('pageTitle','months'));
    }

    public function create(){
        $pageTitle = 'Add Month';
        return view('month.create',compact('pageTitle'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $month = Month::findOrFail($id);
        return view('month.edit',compact('pageTitle','month'));

    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string'
        ]);

        $month = new Month();
        $month->title = $request->title;
        $month->slug = Str::slug($request->title);
        $month->year = $request->year;
        $month->save();

        $notify[] = ['success', 'Month has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'required|string'
        ]);

        $month = Month::findOrFail($id);
        $month->title = $request->title;
        $month->slug = Str::slug($request->title);
        $month->year = $request->year;
        $month->status = $request->status ? 1 : 0;
        $month->save();
        

        $notify[] = ['success', 'Month has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $month = Month::findOrFail($request->id);
        $month->delete();

        $notify[] = ['success', 'Month has been deleted'];
        return back()->withNotify($notify);
    }
}
