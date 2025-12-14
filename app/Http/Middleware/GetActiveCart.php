<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use App\Traits\Carts\CartTrait;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GetActiveCart
{
    use CartTrait  ;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $cart =  $this->getCartBasedAuth() ;
        view()->share('cart' ,$cart);
        return $next($request);
    }
}
