<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Trait\image;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use image;
    public function AllCategory(){
        $Categories=Category::latest()->get();
        return view('Admin.category.index',compact('Categories'));

    }
    public function AddCategory(){
        return view('Admin.category.add_category');

    }

    public function StoreCategory(Request $request){
        if($request->file('image')){
            $ImageName = $this->categoryfileUpload($request,'image');
            Category::insert([
                'category_name'=>$request->category_name,
                'category_slug'=>strtolower(str_replace(' ','-',$request->category_name)),
                'image'=>$ImageName,
            ]);
            toastr()->success('Category Has Been Insert');
            return redirect()->back();
        }
    }

    public function EditCategory($id){
        $category=category::find($id);
        return view('Admin.category.edit_category',compact('category'));
    }

    public function UpdateCategory(Request $request,$id){
        if($request->file('image')){
            $ImageName = $this->categoryfileUpload($request,'image');
            category::find($id)->update([
                'category_name'=>$request->category_name,
                'category_slug'=>strtolower(str_replace(' ','-',$request->category_name)),
                'image'=>$ImageName,
            ]);
            toastr()->success('Category Has Been Insert');
            return redirect()->route('all.category');
        }else{

            category::find($id)->update([
                'category_name'=>$request->category_name,
                'category_slug'=>strtolower(str_replace(' ','-',$request->category_name)),
            ]);
            toastr()->success('Category Has Been Insert');
            return redirect()->route('all.category');

        }
    }

    public function DeleteCategory($id){
        $category=category::find($id);
        // $image=$category->image;
        // unlink($image);
        $category->delete();
        toastr()->warning('Data Has Been Delete Successfully');
        return redirect()->back();

    }
}
