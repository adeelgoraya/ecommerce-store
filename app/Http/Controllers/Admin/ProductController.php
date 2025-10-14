<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\brand;
use App\Models\category;
use App\Models\multiimg;
use App\Models\product;
use App\Models\subcategory;
use App\Trait\image;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\Request;

class ProductController extends Controller
{

        //
         public function AllProduct(){
            $products = product::latest()->get();
            return view('Admin.product.index',compact('products'));
        } // End Method

        public function AddProduct(){
            $brands = brand::latest()->get();
            $categories = category::latest()->get();
            return view('Admin.product.add_product',compact('brands','categories'));
        }
        use image;
        public function StoreProduct(Request $request){
            $image = $request->file('product_thambnail');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager=new ImageManager(new Driver());
            $img=$manager->read($image);
            $img->resize(800,800)->save(public_path('/uploads/products/'.$name_gen));
            // Image::make($image)->resize(800,800)->save('upload/products/'.$name_gen);
            $save_url = 'uploads/products/'.$name_gen;
            $product_id = Product::insertGetId([
                'brand_id' => $request->brand_id,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'product_name' => $request->product_name,
                'product_slug' => strtolower(str_replace(' ','-',$request->product_name)),
                'product_code' => $request->product_code,
                'product_qty' => $request->product_qty,
                'product_tags' => $request->product_tags,
                'product_size' => $request->product_size,
                'product_color' => $request->product_color,

                'selling_price' => $request->selling_price,
                'discount_price' => $request->discount_price,
                'short_descp' => $request->short_descp,
                'long_descp' => $request->long_descp,

                'hot_deals' => $request->hot_deals,
                'featured' => $request->featured,
                'special_offer' => $request->special_offer,
                'special_deals' => $request->special_deals,

                'product_thambnail' => $save_url,
                // 'vendor_id' => $request->vendor_id,
                'status' => 1,
                'created_at' => Carbon::now(),

            ]);



$images = $request->file('multi_img');
foreach($images as $img){
    $make_name = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
    $manager=new ImageManager(new Driver());
    $img=$manager->read($img);
    $img->resize(800,800)->save(public_path('/uploads/gallery/'.$make_name));
// Image::make($img)->resize(800,800)->save('upload/products/gallery/'.$make_name);
$uploadPath = 'uploads/gallery/'.$make_name;
multiimg::insert([
    'product_id' => $product_id,
    'photo_name' => $uploadPath,
    'created_at' => Carbon::now(),

]);
} // end foreach

/// End Multiple Image Upload From her //////


toastr()->success('Product Has Been Insert');
return redirect()->route('all.product');
}

public function EditProduct($id){
    $multiImgs = MultiImg::where('product_id',$id)->get();
    $brands = Brand::latest()->get();
    $categories = Category::latest()->get();
    $subcategory = subcategory::latest()->get();
    $products = Product::findOrFail($id);
    return view('Admin.product.edit_product',compact('brands','categories','products','subcategory','multiImgs'));
}// End Method


public function UpdateProduct(Request $request ,$id){

   Product::find($id)->update([
        'brand_id' => $request->brand_id,
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'product_name' => $request->product_name,
        'product_slug' => strtolower(str_replace(' ','-',$request->product_name)),
        'product_code' => $request->product_code,
        'product_qty' => $request->product_qty,
        'product_tags' => $request->product_tags,
        'product_size' => $request->product_size,
        'product_color' => $request->product_color,

        'selling_price' => $request->selling_price,
        'discount_price' => $request->discount_price,
        'short_descp' => $request->short_descp,
        'long_descp' => $request->long_descp,
        'hot_deals' => $request->hot_deals,
        'featured' => $request->featured,
        'special_offer' => $request->special_offer,
        'special_deals' => $request->special_deals,

        // 'vendor_id' => $request->vendor_id,
        'status' => 1,
        'created_at' => Carbon::now(),

    ]);
    toastr()->success('Product Has Been Updated successfully');
    return redirect()->route('all.product');
}

public function UpdateProductThambnail(Request $request){

    $pro_id = $request->id;
    $oldImage = $request->old_img;


    $image = $request->file('product_thambnail');
    $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
    $manager=new ImageManager(new Driver());
    $img=$manager->read($image);
    $img->resize(800,800)->save(public_path('/uploads/products/'.$name_gen));
    // Image::make($image)->resize(800,800)->save('upload/products/'.$name_gen);
    $save_url = 'uploads/products/'.$name_gen;

     if (file_exists($oldImage)) {
       unlink($oldImage);
    }

    Product::findOrFail($pro_id)->update([

        'product_thambnail' => $save_url,
        'updated_at' => Carbon::now(),
    ]);


    toastr()->success('Product Thambnail  Has Been Updated successfully');
    return redirect()->back();


}// End Method




public function UpdateMultiimage(Request $request){

    $imgs = $request->multi_img;

    foreach($imgs as $id => $img ){
        $imgDel = MultiImg::find($id);
        unlink($imgDel->photo_name);

// $make_name = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
//     Image::make($img)->resize(800,800)->save('upload/products/multi-image/'.$make_name);
//     $uploadPath = 'upload/products/multi-image/'.$make_name;

    $make_name = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
    $manager=new ImageManager(new Driver());
    $img=$manager->read($img);
    $img->resize(800,800)->save(public_path('/uploads/gallery/'.$make_name));
// Image::make($img)->resize(800,800)->save('upload/products/gallery/'.$make_name);
$uploadPath = 'uploads/gallery/'.$make_name;
    MultiImg::where('id',$id)->update([
        'photo_name' => $uploadPath,
        'updated_at' => Carbon::now(),

    ]);
    } // end foreach


    toastr()->success('Product Gallery  Has Been Updated successfully');
    return redirect()->back();

}// End Method


public function MulitImageDelelte($id){
    $oldImg = MultiImg::findOrFail($id);
    unlink($oldImg->photo_name);

    MultiImg::findOrFail($id)->delete();


    toastr()->success('Product Gallery  Has Been Updated deleted');
    return redirect()->back();

}// End Method



public function ProductInactive($id){

    Product::findOrFail($id)->update(['status' => 0]);
    $notification = array(
        'message' => 'Product Inactive',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification);

}// End Method


  public function ProductActive($id){

    Product::findOrFail($id)->update(['status' => 1]);
    $notification = array(
        'message' => 'Product Active',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification);

}// End Method


public function ProductDelete($id){

    $product = Product::findOrFail($id);
    unlink($product->product_thambnail);
    Product::findOrFail($id)->delete();



    return redirect()->back();

}// End Method
public function ProductStock(){
    $products = Product::latest()->get();
    return view('Admin.product.product_stock',compact('products'));

}// End Method
}

