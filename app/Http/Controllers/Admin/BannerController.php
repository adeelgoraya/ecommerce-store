<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\banner;
use App\Trait\image;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function AllBanner(){
        $banner =banner::latest()->get();
        return view('Admin.banner.index',compact('banner'));

    }
    public function AddBanner(){
        return view('Admin.banner.Add_banner');
    }
use image;
    public function StoreBanner(Request $request){
        if($request->file('banner_image')){
            $ImageName = $this->bannerfileUpload($request,'banner_image');
            Banner::insert([
                'banner_title' => $request->banner_title,
                'banner_url' => $request->banner_url,
                'banner_image' => $ImageName,
            ]);
        toastr()->success('Banner Has Been Insert');
        return redirect()->route('all.banner');
    }
}


public function EditBanner($id){
    $banner  = banner::findOrFail($id);
    return view('Admin.banner.edit_banner',compact('banner'));
}// End Method


public function UpdateBanner(Request $request,$id){

    // $slider_id = $request->id;
    $old_img = $request->old_image;
        if($request->file('banner_image')){
            $ImageName = $this->bannerfileUpload($request,'banner_image');

    if (file_exists($old_img)) {
       unlink($old_img);
    }

    banner::findOrFail($id)->update([
        'banner_title' => $request->banner_title,
        'banner_url' => $request->banner_url,
    ]);


    toastr()->success('Banner Has Been Update successfully');
    return redirect()->route('all.banner');

    } else {

        banner::findOrFail($id)->update([
            'banner_title' => $request->banner_title,
            'banner_url' => $request->banner_url,
        ]);



    toastr()->success('Banner Has Been Update successfully');
    return redirect()->route('all.banner');

    } // end else

}// End Method



public function DeleteBanner($id){

    Banner::findOrFail($id)->delete();
    toastr()->success('banner Has Been deleted successfully');
    return redirect()->back();

}// End Method
}
