<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\order;
use App\Models\orderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AllUserController extends Controller
{
    public function UserAccount(){
        $id = Auth::user()->id;
        $userData = User::find($id);
        return view('frontend.User.page.acount_detail',compact('userData'));

    } // End Method

    public function UserChangePassword(){
        return view('frontend.User.page.user_password' );
   } // End Method

   public function UserOrderPage(){
    $id = Auth::user()->id;
    $orders = order::where('user_id',$id)->orderBy('id','DESC')->get();
    return view('frontend.User.page.user_order',compact('orders'));
}// End Method

public function UserOrderDetails($order_id){

    $order = Order::where('id',$order_id)->where('user_id',Auth::id())->first();
    $orderItem = orderItem::with('product')->where('order_id',$order_id)->orderBy('id','DESC')->get();

    return view('frontend.User.page.order_detail',compact('order','orderItem'));

}// End Method

public function UserOrderInvoice($order_id){

    $order = Order::where('id',$order_id)->where('user_id',Auth::id())->first();
    $orderItem = OrderItem::with('product')->where('order_id',$order_id)->orderBy('id','DESC')->get();

    $pdf = Pdf::loadView('frontend.User.page.order_invoice', compact('order','orderItem'))->setPaper('a4')->setOption([
            'tempDir' => public_path(),
            'chroot' => public_path(),
    ]);
    return $pdf->download('invoice.pdf');

}// End Method

public function ReturnOrder(Request $request,$order_id){

    Order::findOrFail($order_id)->update([
        'return_date' => Carbon::now()->format('d F Y'),
        'return_reason' => $request->return_reason,
        'return_order' => 1,
    ]);

     toastr()->success('Return Request Send Successfully');
    return redirect()->route('user.order.page');

}// End Method

public function ReturnOrderPage(){

    $orders = Order::where('user_id',Auth::id())->where('return_reason','!=',NULL)->orderBy('id','DESC')->get();
        return view('frontend.User.page.order_return',compact('orders'));

}// End Method
public function UserTrackOrder(){
    return view('frontend.User.page.order_track');
}// End Method

public function OrderTracking(Request $request){

    $invoice = $request->code;

    $track = Order::where('invoice_no',$invoice)->first();

    if ($track) {
       return view('frontend.User.tracking_order.track',compact('track'));

    } else{

   toastr()->success('Invoice Code Is Invalid');
    return redirect()->back();

    }

}// End Method


}
