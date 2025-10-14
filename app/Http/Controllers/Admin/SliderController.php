<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\slider;
use App\Trait\image;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function AllSlider(){
        $sliders=slider::latest()->get();
        return view('Admin.slider.index',compact('sliders'));

    }
    public function AddSlider(){
        return view('Admin.slider.Add_slider');
    }
use image;
    public function StoreSlider(Request $request){
        if($request->file('slider_image')){
            $ImageName = $this->sliderfileUpload($request,'slider_image');
        Slider::insert([
            'slider_title' => $request->slider_title,
            'short_title' => $request->short_title,
            'slider_image' => $ImageName,
        ]);
        toastr()->success('Slider Has Been Insert');
        return redirect()->route('all.slider');
    }
}


public function EditSlider($id){
    $sliders = Slider::findOrFail($id);
    return view('Admin.slider.edit_slider',compact('sliders'));
}// End Method


public function UpdateSlider(Request $request,$id){

    // $slider_id = $request->id;
    $old_img = $request->old_image;
        if($request->file('slider_image')){
            $ImageName = $this->sliderfileUpload($request,'slider_image');

    if (file_exists($old_img)) {
       unlink($old_img);
    }

    Slider::findOrFail($id)->update([
        'slider_title' => $request->slider_title,
        'short_title' => $request->short_title,
        'slider_image' => $ImageName,
    ]);


    toastr()->success('Slider Has Been Update successfully');
    return redirect()->route('all.slider');

    } else {

         Slider::findOrFail($id)->update([
        'slider_title' => $request->slider_title,
        'short_title' => $request->short_title,
    ]);


    toastr()->success('Slider Has Been Update successfully');
    return redirect()->route('all.slider');

    } // end else

}// End Method



public function DeleteSlider($id){

    $slider=Slider::findOrFail($id);
    // $img=;

    // unlink($slider->slider_image);
    Slider::findOrFail($id)->delete();
    toastr()->success('Slider Has Been deleted successfully');
    return redirect()->back();

}// End Method

}
