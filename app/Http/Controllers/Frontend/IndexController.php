<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\multiimg;
use App\Models\product;
use App\Models\subcategory;
use Illuminate\Http\Request;

class IndexController extends Controller
{

    public function Index(){
        return view('frontend.index');
    }

    public function ProductController($id){
$product=product::find($id);
$color = $product->product_color;
$product_color = explode(',', $color);

$size = $product->product_size;
$product_size = explode(',', $size);

$multiimges=multiimg::where('product_id',$id)->get();

$relatedproduct=product::where('category_id',$product->category_id)->where('id','!=',$id)->orderBy('id','DESC')->limit(4)->get();
return view('frontend.product.product_detail',compact('product','product_color','product_size','multiimges','relatedproduct'));
    }


    public function CatWiseProduct(Request $request,$id,$slug){
        $products = Product::where('status',1)->where('category_id',$id)->orderBy('id','DESC')->paginate(3);
        $categories = category::orderBy('category_name','ASC')->get();
      $breadcat=category::where('id',$id)->first();
      $newProduct = Product::orderBy('id','DESC')->limit(3)->get();
        return view('frontend.product.category_product',compact('products','categories','breadcat','newProduct'));

       }// End Method

       public function SubCatWiseProduct(Request $request,$id,$slug){
        $products = Product::where('status',1)->where('subcategory_id',$id)->orderBy('id','DESC')->get();
        $categories = Category::orderBy('category_name','ASC')->get();

        $breadsubcat = subcategory::where('id',$id)->first();

        $newProduct = Product::orderBy('id','DESC')->limit(3)->get();

        return view('frontend.product.subcategory_product',compact('products','categories','breadsubcat','newProduct'));

       }// End Method

       public function ProductViewAjax($id){
        $product = Product::with('category','brand')->findOrFail($id);
        $color = $product->product_color;
        $product_color = explode(',', $color);

        $size = $product->product_size;
        $product_size = explode(',', $size);

        return response()->json(array(

         'product' => $product,
         'color' => $product_color,
         'size' => $product_size,

        ));

     }// End Method
     public function ProductSearch(Request $request){

        $request->validate(['search' => "required"]);

        $item = $request->search;
        $categories = Category::orderBy('category_name','ASC')->get();
        $products = Product::where('product_name','LIKE',"%$item%")->get();
        $newProduct = Product::orderBy('id','DESC')->limit(3)->get();
        return view('frontend.product.product_search',compact('products','item','categories','newProduct'));

    }// End Method


    public function SearchProduct(Request $request){

        $request->validate(['search' => "required"]);

         $item = $request->search;
         $products = Product::where('product_name','LIKE',"%$item%")->select('product_name','product_slug','product_thambnail','selling_price','id')->limit(6)->get();

         return view('frontend.product.product_serach_ajax',compact('products'));

      }// End Method

    public function SearchProductMob(Request $request){

        $request->validate(['search' => "required"]);

         $item = $request->search;

         $products = Product::where('product_name','LIKE',"%$item%")->select('product_name','product_slug','product_thambnail','selling_price','id')->limit(6)->get();
         return view('frontend.product.product_serach_ajax',compact('products'));

      }// End Method

      public function shopPage(){

         $products = Product::where('status', 1)->orderBy('id', 'DESC')->get();
        $categories = category::orderBy('category_name','ASC')->get();
      $newProduct = Product::orderBy('id','DESC')->limit(3)->get();
        return view('frontend.product.product_shop',compact('products','categories','newProduct'));

       }// End Method

    //    public function shopFilter(Request $request){
    //     $data = $request->all();
    //     /// Filter For Category
    //     $catUrl ="";
    //     if (!empty($data['category'])) {
    //         foreach ($data['category'] as $category) {
    //             if(empty($catUrl)) {
    //                 $catUrl .='&category='.$category;
    //             }else{
    //                 $catUrl .=','.$category;
    //             }
    //         }
    //     }
    //     return redirect()->route('shop',$catUrl);
    // }
       }



