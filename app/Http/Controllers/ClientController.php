<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index()
    {
        $pageTitle = 'Clients';
        $clients = Client::orderBy('created_at', 'desc')->paginate(20);
        return view('client.index', compact('pageTitle', 'clients'));
    }

    public function create()
    {
        $pageTitle = 'Add Client';
        return view('client.create', compact('pageTitle'));
    }

    public function edit($id)
    {
        $pageTitle = 'Update';
        $client = Client::findOrFail($id);
        return view('client.edit', compact('pageTitle', 'client'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'nid_number' => 'nullable|string',
            // 'address' => 'nullable|string|max:255',
            // 'city' => 'nullable|string|max:100',
            // 'state' => 'nullable|string|max:100',
            // 'zip_code' => 'nullable|string|max:10',
            'phone' => 'nullable|numeric|digits:11',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nid_image.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'amount' => 'nullable|numeric',
        ]);

        $client = new Client();
        $client->title = $request->title;
        $client->slug = Str::slug($request->title);
        $client->description = $request->description;
        $client->nid_number = $request->nid_number;
        // $client->address = $request->address;
        // $client->city = $request->city;
        // $client->state = $request->state;
        // $client->zip_code = $request->zip_code;
        $client->phone = $request->phone;
        $client->amount = $request->amount;

        // Handling single main image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/client'), $filename);
            $client->image = 'uploads/client/' . $filename;
        }


        // Handling single main image upload
        if ($request->hasFile('nid_image')) {
            $file = $request->file('nid_image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/client'), $filename);
            $client->nid_image = 'uploads/client/' . $filename;
        }


        // Handling multiple images upload
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $file) {
                $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/client'), $filename);
                $images[] = 'uploads/client/' . $filename;
            }
            $client->images = $images; // Storing as JSON array
        }

        $client->save();

        $notify[] = ['success', 'Client has been created successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'nid_number' => 'nullable|string',
            // 'address' => 'nullable|string|max:255',
            // 'city' => 'nullable|string|max:100',
            // 'state' => 'nullable|string|max:100',
            // 'zip_code' => 'nullable|string|max:10',
            'phone' => 'nullable|numeric|digits:11',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nid_image.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'amount' => 'nullable|numeric',
        ]);

        $client = Client::findOrFail($id);
        $client->title = $request->title;
        $client->slug = Str::slug($request->title);
        $client->description = $request->description;
        $client->nid_number = $request->nid_number;
        // $client->address = $request->address;
        // $client->city = $request->city;
        // $client->state = $request->state;
        // $client->zip_code = $request->zip_code;
        $client->phone = $request->phone;
        $client->amount = $request->amount;

        // Update the main image if a new one is uploaded
        if ($request->hasFile('image')) {
            // Delete the old main image, if it exists
            if ($client->image && file_exists(public_path($client->image))) {
                unlink(public_path($client->image));
            }

            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/client'), $filename);
            $client->image = 'uploads/client/' . $filename;
        }


        // Handling single image upload
        if ($request->hasFile('nid_image')) {
            // Delete the old  image, if it exists
            if ($client->nid_image && file_exists(public_path($client->nid_image))) {
                unlink(public_path($client->nid_image));
            }

            $file = $request->file('nid_image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/client'), $filename);
            $client->nid_image = 'uploads/client/' . $filename;
        }


        // Update multiple images if new ones are uploaded
        if ($request->hasFile('images')) {
            // Delete old images if they exist
            if ($client->images) {
                foreach ($client->images as $oldImage) {
                    if (file_exists(public_path($oldImage))) {
                        unlink(public_path($oldImage));
                    }
                }
            }

            // Save new images
            $images = [];
            foreach ($request->file('images') as $file) {
                $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/client'), $filename);
                $images[] = 'uploads/client/' . $filename;
            }
            $client->images = $images; // Storing as JSON array
        }

        $client->save();


        $notify[] = ['success', 'Client has been updated successfully'];
        return back()->withNotify($notify);
    }

    public function delete(Request $request)
    {
        $client = Client::findOrFail($request->id);
        if ($client->image && file_exists(public_path($client->image))) {
            unlink(public_path($client->image));
        }
        if ($client->nid_image && file_exists(public_path($client->nid_image))) {
            unlink(public_path($client->nid_image));
        }
        $client->delete();

        $notify[] = ['success', 'Client has been deleted'];
        return back()->withNotify($notify);
    }
}
