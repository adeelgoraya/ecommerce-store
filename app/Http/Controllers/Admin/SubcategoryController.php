<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\subcategory;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{

    public function AllSubCategory(){
        $SubCategories=Subcategory::latest()->get();
        return view('Admin.subCategory.index',compact('SubCategories'));

    }
    public function AddSubCategory(){
        $Categories=Category::latest()->get();
        return view('Admin.subCategory.add_subCategory',compact('Categories'));

    }

    public function StoreSubCategory(Request $request){


            Subcategory::insert([
                'category_id'=>$request->category_id,
                'subcategory_name'=>$request->subcategory_name,
                'subcategory_slug'=>strtolower(str_replace(' ','-',$request->subcategory_name)),

            ]);
            toastr()->success('SubCategory Has Been Insert');
            return redirect()->back();


    }

    public function EditSubCategory($id){
        $subcategory=Subcategory::find($id);
        $Categories=category::latest()->get();
        return view('Admin.subCategory.edit_subcategory',compact('subcategory','Categories'));
    }

    public function UpdateSubCategory(Request $request,$id){


            Subcategory::find($id)->update([

                'category_id'=>$request->category_id,
                'subcategory_name'=>$request->subcategory_name,
                'subcategory_slug'=>strtolower(str_replace(' ','-',$request->subcategory_name)),


            ]);


            toastr()->success('SubCategory Has Been Insert');
            return redirect()->route('all.subcategory');



        }
        public function DeleteSubCategory($id){
            $subcategory=subcategory::find($id);
            // $image=$category->image;
            // unlink($image);
            $subcategory->delete();
            toastr()->warning('Data Has Been Delete Successfully');
            return redirect()->back();

        }
        public function GetSubCategory($category_id){
            $subcat = SubCategory::where('category_id',$category_id)->orderBy('subcategory_name','ASC')->get();
                return json_encode($subcat);

        }// End Method
    }
