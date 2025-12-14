<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = ['product_stock_id' , 'user_id'] ;

    public function productStock(){
        return $this->belongsTo(ProductStock::class);
    }


    public function getProductAttribute(){
        return $this->productStock?->product ;
    }
   

}
