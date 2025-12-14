<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\AboutStruc;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use App\Models\HomeImage;
use App\Traits\SeoTrait;

class HomeController extends Controller
{

    use SeoTrait;

    public function index()
    {
        $data['sliders1'] = Slider::active()->sliderNumber(1)->get();
        $data['sliders2'] = Slider::active()->sliderNumber(2)->get();
        $data['sliders3'] = Slider::active()->sliderNumber(3)->get();
        $data['categoriesHaveProduct'] = Category::active()->hasproducts()->with(['activeProducts' => function($q){
             $q->whereHas('stocks') ;
        }])->whereHas('products' ,function($q){
            $q->whereHas('stocks') ;
        })->get();
        $data['brandsHaveProduct'] = Brand::active()->hasproducts()->with(['activeProducts' => function($q){
             $q->whereHas('stocks') ;
        }])->whereHas('products' ,function($q){
            $q->whereHas('stocks') ;
        })->get();
        $data['homeImages'] = HomeImage::active()->orderBy('order')->get();
        $data['productsHaveDiscount'] = Product::active()->sold()->hasStock()->hasDiscount()->get();
        $best = Product::active()->hasStock()->take(8)->orders()->get();
        $data['bestSeller'] =  $best->isEmpty() ? Product::active()->hasStock()->take(8)->get() : $best;
        $data['products'] = Product::active()->hasStock()->take(10)->inRandomOrder()->get();
        $data['blogs'] = Blog::active()->get();
        $data['about_strucs'] = AboutStruc::active()->get();
        list($data['schema'], $data['metatags']) = $this->homePageSeo();
        return view('website.home.index',$data);
    }



}
