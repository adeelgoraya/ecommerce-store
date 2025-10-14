<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $guarded = [];

    public function category(){
        return $this->belongsTo(category::class);
    }
    public function brand(){
        return $this->belongsTo(brand::class);
    }
    public function subcategory(){
        return $this->belongsTo(subcategory::class);
    }
}
