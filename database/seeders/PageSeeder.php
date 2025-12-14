<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $data = [
            ['title_ar'=>'terms and conditions','title_en'=>'terms and conditions','id'=>'1'],
            ['title_ar'=>'shipping','title_en'=>'shipping','id'=>'2'],
       ];

       Setting::insert($data);
    }
}
