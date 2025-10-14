<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\coupon;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function AllCoupon(){
        $coupones=coupon::latest()->get();
        return view('Admin.Coupon.All_coupon',compact('coupones'));

    }
    public function AddCoupon(){
        return view('Admin.Coupon.add_coupon');
    }

    public function StoreCoupon(Request $request){
        Coupon::insert([
            'coupon_name'=>strtoupper($request->coupon_name),
            'coupon_discount'=>$request->coupon_discount,
            'coupon_validity'=>$request->coupon_validity,
            'created_at'=>Carbon::now(),

        ]);
        toastr()->success('Coupon Has Been Insert');
        return redirect()->back();

    }

    public function EditeCoupon($id){
        $coupone=Coupon::find($id);
        return view('Admin.Coupon.Edit_coupon',compact('coupone'));
    }
    public function UpdateCoupon(Request $request,$id){
        Coupon::find($id)->update([
            'coupon_name'=>strtoupper($request->coupon_name),
            'coupon_discount'=>$request->coupon_discount,
            'coupon_validity'=>$request->coupon_validity,
            'created_at'=>Carbon::now(),

        ]);
        toastr()->success('Coupon Has Been Update Successfully');
        return redirect()->route('all.coupon');
    }

    public function DellCoupon($id){
        $coupones=Coupon::find($id)->delete();
        toastr()->success('Coupon Has Been Delete Successfully');
        return redirect()->back();
    }
    }
