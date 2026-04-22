<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    public function showProfile(){
        return view('profile');
    }

    public function editProfile(Request $request){
        $user = User::find(session('user')->id);

        if($request->hasFile('profile')){

            $filename = $request->file('profile'); // Get the file name

            // Set a unique name
            $newfilename = time() . "_" . $filename->getClientOriginalExtension(); //.jpg

            // Move to the permanent location
            $filename->move(public_path('uploads'), $newfilename);

            // variable = value;
            $user->profile_pic = $newfilename;

        }

        $user->name = $request->name;
        $user->email = $request->email;

        // UPDATE users SET...
        // Apply to all changes
        $user->save();

        //Refresh session
        session(['user' => $user]);

        return back()->with('success', 'Profile updated successfully');

    }
}
