<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\order;
use App\Models\orderItem;
use App\Models\product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function PendingOrder(){
        $orders = order::where('status','pending')->orderBy('id','DESC')->get();
        return view('Admin.orders.pending_order',compact('orders'));
    } // End Method

    public function AdminOrderDetails($order_id){

        $order = Order::where('id',$order_id)->first();
        $orderItem = orderItem::with('product')->where('order_id',$order_id)->orderBy('id','DESC')->get();

        return view('Admin.orders.admin_order_detail',compact('order','orderItem'));

    }// End Method

    public function AdminConfirmedOrder(){
        $orders = Order::where('status','confirm')->orderBy('id','DESC')->get();
        return view('Admin.orders.confirmed_orders',compact('orders'));
    } // End Method


 public function AdminProcessingOrder(){
        $orders = Order::where('status','processing')->orderBy('id','DESC')->get();
        return view('Admin.orders.processing_order',compact('orders'));
    } // End Method


    public function AdminDeliveredOrder(){
        $orders = Order::where('status','deliverd')->orderBy('id','DESC')->get();
        return view('Admin.orders.delivered_order',compact('orders'));
    } // End Method

    public function PendingToConfirm($order_id){
        Order::findOrFail($order_id)->update(['status' => 'confirm']);


        toastr()->success('Order Confirm Successfully');
        return redirect()->route('admin.confirmed.order');


    }// End Method

    public function ConfirmToProcess($order_id){
        Order::findOrFail($order_id)->update(['status' => 'processing']);

        toastr()->success('Order Processing Successfully');
        return redirect()->route('admin.processing.order');
    }// End Method


      public function ProcessToDelivered($order_id){

        $product = OrderItem::where('order_id',$order_id)->get();
     foreach($product as $item){
         product::where('id',$item->product_id)
                 ->update(['product_qty' => DB::raw('product_qty-'.$item->qty) ]);
     }
        Order::findOrFail($order_id)->update(['status' => 'deliverd']);

        toastr()->success('Order Deliverd Successfully');
        return redirect()->route('admin.delivered.order');


    }// End Method

    public function AdminInvoiceDownload($order_id){

        $order = Order::where('id',$order_id)->first();
        $orderItem = OrderItem::with('product')->where('order_id',$order_id)->orderBy('id','DESC')->get();

        $pdf = Pdf::loadView('Admin.orders.admin_order_invoice', compact('order','orderItem'))->setPaper('a4')->setOption([
                'tempDir' => public_path(),
                'chroot' => public_path(),
        ]);
        return $pdf->download('invoice.pdf');

    }// End Method
    public function Dellorder($id){
        order::find($id)->delete();

        toastr()->success('Order delete Successfully');
        return redirect()->back();

    }

}
