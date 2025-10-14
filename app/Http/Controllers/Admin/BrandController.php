<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\brand;
use App\Trait\image;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    use image;
    public function allBrand(){
        $brands=brand::latest()->get();
        return view('Admin.brand.index',compact('brands'));

    }
    public function addBrand(){
        return view('Admin.brand.add_brand');

    }

    public function storeBrand(Request $request){
        if($request->file('image')){
            $ImageName = $this->categoryfileUpload($request,'image');
            brand::insert([
                'brand_name'=>$request->brand_name,
                'brand_slug'=>strtolower(str_replace(' ','-',$request->brand_name)),
                'brand_image'=>$ImageName,
            ]);
            toastr()->success('Brand Has Been Insert');
            return redirect()->back();

        }
    }

    public function editBrand($id){
        $brand=brand::find($id);
        return view('Admin.brand.edit_brand',compact('brand'));
    }

    public function updateBrand(Request $request,$id){
        if($request->file('image')){
            $ImageName = $this->categoryfileUpload($request,'image');
            brand::find($id)->update([
               'brand_name'=>$request->brand_name,
                'brand_slug'=>strtolower(str_replace(' ','-',$request->brand_name)),
                'brand_image'=>$ImageName,
            ]);
            toastr()->success('Brand Has Been update successfully');
            return redirect()->route('brand.index');
        }else{

            brand::find($id)->update([
                'brand_name'=>$request->brand_name,
                 'brand_slug'=>strtolower(str_replace(' ','-',$request->brand_name)),
             ]);
            toastr()->success('Brand Has Been update successfully');
            return redirect()->route('brand.index');

        }
    }

    public function deleteBrand($id){
        $category=brand::find($id);
        // $image=$category->image;
        // unlink($image);
        $category->delete();
        toastr()->warning('Data Has Been Delete Successfully');
        return redirect()->back();

    }
}
