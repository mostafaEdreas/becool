<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $data = [
            ['name_ar'=>'home','name_en'=>'الرئيسية','segment'=>'home' ,'type' =>'main' ],
            // ['name_ar'=>'products','name_en'=>'المنتجات','segment'=>'products' ,'type' =>'main' ],
            // ['name_ar'=>'about us','name_en'=>'نبذه عنا','segment'=>'about-us' ,'type' =>'main' ],
            // ['name_ar'=>'contact us','name_en'=>'تواصل معنا','segment'=>'contact-us' ,'type' =>'main' ],
       ];

       Setting::insert($data);
    }
}
