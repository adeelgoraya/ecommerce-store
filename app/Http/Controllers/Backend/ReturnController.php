<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\order;

class ReturnController extends Controller
{
    public function ReturnRequest(){
        $orders =order::Where('return_order',1)->orderBy('id','DESC')->get();
        return view('Admin.retrun_order.return_request',compact('orders'));

    } // End Method

    public function ReturnRequestApproved($order_id){

        Order::where('id',$order_id)->update(['return_order' => 2]);

        toastr()->success('Return Order Successfully');
        return redirect()->back();

    } // End Method

    public function CompleteReturnRequest(){

        $orders = Order::where('return_order',2)->orderBy('id','DESC')->get();
        return view('Admin.retrun_order.return_request_complete',compact('orders'));

    } // End Method
    public function Dellreturnorder($id){
        order::find($id)->delete();

        toastr()->success('Order delete Successfully');
        return redirect()->back();

    }
}
