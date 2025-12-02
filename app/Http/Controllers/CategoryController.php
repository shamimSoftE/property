<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(){
        $pageTitle = 'Categories';
        $categories = Category::orderBy('created_at','desc')->paginate(20);
        return view('category.index',compact('pageTitle','categories'));
    }

    public function create(){
        $pageTitle = 'Add Category';
        return view('category.create',compact('pageTitle'));
    }

    public function edit($id){
        $pageTitle = 'Update';
        $category = Category::findOrFail($id);
        return view('category.edit',compact('pageTitle','category'));

    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string'
        ]);

        $category = new Category();
        $category->title = $request->title;
        $category->slug = Str::slug($request->title);
        $category->description = $request->description;
        $category->save();

        $notify[] = ['success', 'Category has been created successfully'];
        return back()->withNotify($notify);

    }

    public function update(Request $request,$id){

        $request->validate([
            'title' => 'required|string'
        ]);

        $category = Category::findOrFail($id);
        $category->title = $request->title;
        $category->slug = Str::slug($request->title);
        $category->description = $request->description;
        $category->status = $request->status ? 1 : 0;
        $category->save();
        

        $notify[] = ['success', 'Category has been updated successfully'];
        return back()->withNotify($notify);

    }

    public function delete(Request $request){
        $category = Category::findOrFail($request->id);
        $category->delete();

        $notify[] = ['success', 'Category has been deleted'];
        return back()->withNotify($notify);
    }
}
