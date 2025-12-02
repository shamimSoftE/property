<?php

namespace App\Http\Controllers;

use App\Models\House;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HouseController extends Controller
{
    public function index(){
        $pageTitle = 'Houses';
        $houses = House::orderBy('created_at','desc')->paginate(20);
        return view('house.index',compact('pageTitle','houses'));
    }

    public function create(){
        $pageTitle = 'Add House';
        return view('house.create',compact('pageTitle'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $house = House::findOrFail($id);
        return view('house.edit',compact('pageTitle','house'));

    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string'
        ]);

        $house = new House();
        $house->title = $request->title;
        $house->slug = Str::slug($request->title);
        $house->phone = $request->phone;
        $house->address = $request->address;
        $house->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/house'), $filename);
            $house->image = 'uploads/house/' . $filename;
        }
        $house->save();

        $notify[] = ['success', 'House has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'required|string'
        ]);

        $house = House::findOrFail($id);
        $house->title = $request->title;
        $house->slug = Str::slug($request->title);
        $house->phone = $request->phone;
        $house->address = $request->address;
        $house->description = $request->description;
        $house->status = $request->status ? 1 : 0;
        if ($request->hasFile('image')) {
            // Delete the old main image, if it exists
            if ($house->image && file_exists(public_path($house->image))) {
                unlink(public_path($house->image));
            }

            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/house'), $filename);
            $house->image = 'uploads/house/' . $filename;
        }
        $house->save();


        $notify[] = ['success', 'House has been updated successfully'];
        return back()->withNotify($notify);

    }

    // public function delete(Request $request){
    //     $house = House::findOrFail($request->id);
    //     $house->delete();
    //     $notify[] = ['success', 'House has been deleted'];
    //     return back()->withNotify($notify);
    // }

    public function delete(Request $request) {
        $house = House::findOrFail($request->id);

        $hasFlats = DB::table('flats')->where('house_id', $house->id)->exists();

        if ($hasFlats) {
            $notify[] = ['error', 'This house has associated flats. Please delete the flats first.'];
            return back()->withNotify($notify);
        }
        $house->delete();

        $notify[] = ['success', 'House has been deleted successfully.'];
        return back()->withNotify($notify);
    }
}
