<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $pageTitle = 'User Page';
        return view('user.profile', [
            'user' => $request->user(),
            'pageTitle' => $pageTitle,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Fill user fields from validated request data
        $user->fill($request->validated());

        // Invalidate email verification if email is updated
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Handle the uploaded image
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($user->image && file_exists(public_path($user->image))) {
                unlink(public_path($user->image));
            }

            // Save the new image
            $file = $request->file('image');
            $filename = now()->format('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/user'), $filename);
            $user->image = 'uploads/user/' . $filename;
        }

        // Update username
        $user->username = $request->username;

        // Save user
        $user->save();

        // Notify success
        return back()->with('notify', [['success', 'Profile Information has been updated successfully']]);
    }


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // $request->validateWithBag('userDeletion', [
        //     'password' => ['required', 'current_password'],
        // ]);
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // $notify[] = ['success', 'Delete Account has been updated successfully'];
        // return redirect()->route('login')->withNotify($notify);
        return Redirect::to('/');
    }
}
