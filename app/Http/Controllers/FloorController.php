<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class FloorController extends Controller
{
    public function index(){
        $pageTitle = 'Floors';
        $floors = Floor::with('flat')->orderBy('created_at','desc')->paginate(20);
        return view('floor.index',compact('pageTitle','floors'));
    }

    public function create(){
        $pageTitle = 'Add Floor';
        $flats = Flat::orderBy('id','desc')->get();
        return view('floor.create',compact('pageTitle','flats'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $floor = Floor::findOrFail($id);
        return view('floor.edit',compact('pageTitle','floor'));

    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string'
        ]);

        $floor = new Floor();
        $floor->flat_id = $request->flat_id;
        $floor->title = $request->title;
        $floor->slug = Str::slug($request->title);
        $floor->description = $request->description;
        $floor->save();

        $notify[] = ['success', 'Floor has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'required|string'
        ]);

        $floor = Floor::findOrFail($id);
        $floor->flat_id = $request->flat_id;
        $floor->title = $request->title;
        $floor->slug = Str::slug($request->title);
        $floor->description = $request->description;
        $floor->status = $request->status ? 1 : 0;
        $floor->save();
        

        $notify[] = ['success', 'Floor has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $floor = Floor::findOrFail($request->id);
        $floor->delete();

        $notify[] = ['success', 'Floor has been deleted'];
        return back()->withNotify($notify);
    }

}
