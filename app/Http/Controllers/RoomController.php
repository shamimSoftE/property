<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Flat;
use App\Models\Floor;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    public function index(){
        $pageTitle = 'Flat';
        $rooms = Room::where('status',1)->orderBy('id','desc')->paginate(20);
        return view('room.index',compact('pageTitle','rooms'));
    }

    public function create(){
        $pageTitle = 'Add Flat';
        $flats = Flat::orderBy('id','desc')->get();
        $floors = Floor::orderBy('id','desc')->get();
        $categories = Category::orderBy('id','desc')->get();
        return view('room.create',compact('pageTitle','flats','floors','categories'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $flats = Flat::orderBy('id','desc')->get();
        $categories = Category::orderBy('id','desc')->get();
        $room = Room::findOrFail($id);
        return view('room.edit',compact('pageTitle','flats','categories','room'));

    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string'
        ]);

        $room = new Room();
        $room->flat_id = $request->flat_id;
        $room->floor_id = $request->floor_id;
        $room->category_id = $request->category_id;
        $room->title = $request->title;
        $room->slug = Str::slug($request->title);
        $room->amount = $request->amount;
        $room->description = $request->description;
        $room->save();

        $notify[] = ['success', 'Flat has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'nullable|string'
        ]);

        $room = Room::findOrFail($id);
        if($request->client_id == null && $request->flat_id != null){
            $room->flat_id = $request->flat_id;
            $room->floor_id = $request->floor_id;
            $room->category_id = $request->category_id;
            $room->title = $request->title;
            $room->slug = Str::slug($request->title);
            $room->amount = $request->amount;
            $room->description = $request->description;
            $room->status = $request->status ? 1 : 0;
        }else{
            $room->client_id = $request->client_id;
            $room->booking_date = Carbon::now();
        }
        $room->save();
        

        $notify[] = ['success', 'Flat has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $room = Room::findOrFail($request->id);
        $room->delete();

        $notify[] = ['success', 'Flat has been deleted'];
        return back()->withNotify($notify);
    }

}
