<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ActiveUserController extends Controller
{
    public function AllUser(){
        $users = User::where('role','user')->latest()->get();
        return view('Admin.user.user_all_data',compact('users'));

    } // End Mehtod

    public function DellUser($id){

        User::findOrFail($id)->delete();
        toastr()->success('user Has Been deleted successfully');
        return redirect()->back();

    }// End Method
}
