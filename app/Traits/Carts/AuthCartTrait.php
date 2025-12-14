<?php
namespace App\Traits\Carts;

use App\Models\Cart;
use App\Models\Coupon;



trait AuthCartTrait {

    private function getCart(){

        $user_id = auth()->user()->id ;
       return Cart::with(['items' ,'coupon']) ->firstOrCreate(['user_id' =>  $user_id] );
      
    }




}