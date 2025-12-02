<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(){
        $pageTitle = 'Users';
        $users = User::orderBy('created_at','desc')->paginate(20);
        return view('user.index',compact('pageTitle','users'));
    }

    public function create(){
        $pageTitle = 'Add User';
        $houses = House::orderBy('id','desc')->get();
        return view('user.create',compact('pageTitle','houses'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $user = User::findOrFail($id);
        $houses = House::orderBy('id','desc')->get();
        return view('user.edit',compact('pageTitle','user','houses'));

    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string',
            'username' => 'required|string|unique:users,username',
        ]);  

        $user = new User();
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->house_id = $request->house_id;
        $user->password = bcrypt($request->password);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/user'), $filename);
            $user->image = 'uploads/user/' . $filename;
        }

        $user->save();

        $notify[] = ['success', 'User has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'name' => 'required|string',
            'username' => 'required|string|unique:users,username,' . $id,
        ]);
               

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->house_id = $request->house_id;
        $user->password = bcrypt($request->password);
        $user->status = $request->status ? 1 : 0;

        if ($request->hasFile('image')) {
            // Delete the old main image, if it exists
            if ($user->image && file_exists(public_path($user->image))) {
                unlink(public_path($user->image));
            }

            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/user'), $filename);
            $user->image = 'uploads/user/' . $filename;
        }

        $user->save();
        

        $notify[] = ['success', 'User has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $user = User::findOrFail($request->id);
        $user->delete();

        $notify[] = ['success', 'User has been deleted'];
        return back()->withNotify($notify);
    }
}
