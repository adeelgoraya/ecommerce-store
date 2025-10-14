<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Trait\image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function userDashboard(){
        $id=Auth::user()->id;
       $userData=User::find($id);
        return view('frontend.User.index',compact('userData'));
    }
use image;
    public function userProfile(Request $request){
        $id=Auth::user()->id;
        $user=User::find($id);
        $ImageName = $this->userfileUpload($request,'image');
        $user->photo=$ImageName;
        $user->name=$request->name;
        $user->username=$request->username;
        $user->email=$request->email;
        $user->phone=$request->phone;
        $user->address=$request->address;
        $user->save();
        toastr()->success('profile update successfully!');
        return redirect()->back();

    }

    public function userPasswordUpdate(Request $request){
        // Validation
        $request->validate([
           'old_password' => 'required',
           'new_password' => 'required|confirmed',
       ]);

       // Match The Old Password
       if (!Hash::check($request->old_password, auth::user()->password)) {
           toastr()->error('Old Password Doesn t Match!!');
           return redirect()->back();
       }

       // Update The new password
       User::whereId(auth()->user()->id)->update([
           'password' => Hash::make($request->new_password)

       ]);
       toastr()->success('Password Changed Successfully');
       return redirect()->back();

       }
}
