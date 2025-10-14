<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Trait\image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Login admin
    public function login()
    {
        return view('Admin.login.login');
    }

    public function index()
    {
        return view('Admin.index');
    }
    // Admin Logout
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        toastr()->success('User logout  successfully!');
        return redirect()->route('admin.login');
    }
    // User Logout
    public function userlogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        toastr()->success('User logout  successfully!');
        return redirect()->route('login');
    }

    // Profile
    public function profile()
    {
        // $id=Auth::user()->id;
        // $adminprofile=User::find($id);
        return view('Admin.profile.admin-profile');
    }
    use image;
    public function ProfileUpdate(Request $request)
    {
        $user = Auth::user();
        $ImageName = $this->fileUpload($request, 'image');
        $user->photo = $ImageName;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->save();
        toastr()->success('Update profile successfully!');
        return redirect()->back();
    }

    public function passwordupdate(Request $request)
    {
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
