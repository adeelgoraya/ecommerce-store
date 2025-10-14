<?php

namespace App\Trait;
use Illuminate\Http\Request as HttpRequest;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
trait image
{
    function fileUpload(HttpRequest $request, $InputName, $path ='/uploads'){

        $image = $request->{$InputName};
        $ext = $image->getClientOriginalExtension();
        $ImageName = 'meadia_'.uniqid().".".$ext;

        $image->move(public_path($path),$ImageName);
        return $path."/".$ImageName ;
    }

    function userfileUpload(HttpRequest $request, $InputName, $path ='/uploads/userprofile'){

        $image = $request->{$InputName};
        $ext = $image->getClientOriginalExtension();
        $ImageName = 'meadia_'.uniqid().".".$ext;

        $image->move(public_path($path),$ImageName);
        return $path."/".$ImageName ;
    }

    function brandfileUpload(HttpRequest $request, $InputName, $path ='/uploads/brand'){

        $image =$request->{$InputName};
        $ext=$image->getClientOriginalExtension();
        $ImageName ='meadia_'.uniqid().".".$ext;

        $manager=new ImageManager(new Driver());
        $img=$manager->read($image);
        $img->resize(370,246)->save(public_path('/uploads/brand/'.$ImageName));
        return $path."/".$ImageName ;
    }
    function categoryfileUpload(HttpRequest $request, $InputName, $path ='/uploads/category'){

        $image =$request->{$InputName};
        $ext=$image->getClientOriginalExtension();
        $ImageName ='meadia_'.uniqid().".".$ext;

        $manager=new ImageManager(new Driver());
        $img=$manager->read($image);
        $img->resize(120,120)->save(public_path('/uploads/category/'.$ImageName));
        return $path."/".$ImageName ;
    }

    function productsfileUpload(HttpRequest $request, $InputName, $path ='/uploads/products/thumnails'){

        $image =$request->{$InputName};
        $ext=$image->getClientOriginalExtension();
        $ImageName ='meadia_'.uniqid().".".$ext;

        $manager=new ImageManager(new Driver());
        $img=$manager->read($image);
        $img->resize(800,800)->save(public_path('/uploads/products/thumnails'.$ImageName));
        return $path."/".$ImageName ;
    }
    function productsgallery(HttpRequest $request, $InputName, $path ='/uploads/products/gallery'){

        $image =$request->{$InputName};
        $ext=$image->getClientOriginalExtension();
        $ImageName ='meadia_'.uniqid().".".$ext;

        $manager=new ImageManager(new Driver());
        $img=$manager->read($image);
        $img->resize(800,800)->save(public_path('/uploads/products/gallery'.$ImageName));
        return $path."/".$ImageName ;
    }

    function sliderfileUpload(HttpRequest $request, $InputName, $path ='/uploads/slider'){

        $image =$request->{$InputName};
        $ext=$image->getClientOriginalExtension();
        $ImageName ='meadia_'.uniqid().".".$ext;

        $manager=new ImageManager(new Driver());
        $img=$manager->read($image);
        $img->resize(2376,807)->save(public_path('/uploads/slider/'.$ImageName));
        return $path."/".$ImageName;
    }


    function bannerfileUpload(HttpRequest $request, $InputName, $path ='/uploads/banner'){

        $image =$request->{$InputName};
        $ext=$image->getClientOriginalExtension();
        $ImageName ='meadia_'.uniqid().".".$ext;

        $manager=new ImageManager(new Driver());
        $img=$manager->read($image);
        $img->resize(768,450)->save(public_path('/uploads/banner/'.$ImageName));
        return $path."/".$ImageName;
    }
}
