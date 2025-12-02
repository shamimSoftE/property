<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index(){
        $pageTitle = 'Setting Information';
        $setting = Setting::latest()->first();
        return view('setting.index',compact('pageTitle','setting'));
    }


    public function update(Request $request){

        // $validator = Validator::make($request->all(), [
        //     'favicon'=>'required',
        //     'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif'],
        // ]);

        // // field validation
        // if ($validator->fails()) {
        //     return response()->json([
        //         'errors' => $validator->errors(),
        //     ], 422);
        // }

        if(Setting::latest()->first() == null){
            $setting = new Setting;
        }else{
            $setting = Setting::latest()->first();
        }
        
        $setting->property_name = $request->property_name;
        
        if($request->file('favicon')){
            $file = $request->file('favicon');
            if ($setting->favicon && file_exists(public_path($setting->favicon))) {
                unlink(public_path($setting->favicon));
            }
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('uploads'),$filename);
            $setting->favicon = 'uploads/'.$filename;
        }
        if($request->file('logo')){
            $file = $request->file('logo');
            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('uploads'),$filename);
            $setting->logo = 'uploads/'.$filename;
        }
        $setting->save();
        

        $notify[] = ['success', 'Setting has been updated successfully'];
        return back()->withNotify($notify);

    }


}
