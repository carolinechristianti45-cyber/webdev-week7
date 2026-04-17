<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductCategory extends Model
{
    //
    public function products():HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function product_insert_form(){
        return view('product.insert-form', [
            'product_categories'=> ProductCategory::get()
        ]);
    }

    
}
