<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductAttributeValue extends Model
{
    use HasFactory;
    protected $table = 'product_attribute_values';
    private $lang ;

    protected $fillable = [
        'product_attribute_id',
        'value_id',
    ];


    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // Set the current locale dynamically
        $this->lang = Helper::getLang();

    }



    public function attribute(){
        return $this->belongsTo(ProductAttribute::class,'product_attribute_id') ;
    }


    public function value(){
        return $this->belongsTo(AttributeValue::class) ;
    }


    public function getValueNameAttribute(): mixed{
        return $this->value?->value ;
    }

    public function getAttributeNameAttribute(): mixed{
        return $this->attribute?->attribute_name ;
    }

    public function variants(){
        return $this->hasMany(ProductVariant::class) ;
    }

}
