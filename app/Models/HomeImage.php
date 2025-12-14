<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Helpers\SaveImageTo3Path;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'image',
        'title_en',
        'title_ar',
        'text_en',
        'text_ar',
        'status',
        'order',
        'link',

    ];
    private $lang ;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // Set the current locale dynamically
        $this->lang = Helper::getLang();

    }
    public function delete()
    {
        SaveImageTo3Path::deleteImage($this->image,'home-images');
        SaveImageTo3Path::deleteImage($this->icon,'home-images');
        return parent::delete();
    }
    public function getTitleAttribute(){
        return $this->{'title_'.$this->lang} ;
    }

    public function getTextAttribute(){
        return $this->{'text_'.$this->lang} ;
    }
    public function getImageSourceAttribute($value){

        return Helper::imageIsExists($this->image ,'home-images') ?  Helper::uploadedImagesPath('home-images',$this->image)   : Helper::noImage() ;

    }

    public function getImage200Attribute($value){

        return Helper::imageIsExists($this->image ,'home-images') ?  Helper::uploadedImages200Path('home-images',$this->image)  : Helper::noImage();

    }
    public function scopeActive($query){
        $query->whereStatus(1);
     }

     public function scopeUnactive($query){
        $query->whereStatus(0);
     }
}
