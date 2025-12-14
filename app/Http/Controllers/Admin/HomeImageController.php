<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Helpers\SaveImageTo3Path;
use App\Http\Controllers\Controller;
use App\Http\Requests\HomeImageRequest;
use App\Models\HomeImage;
use Exception;
use Illuminate\Http\Request;

class HomeImageController extends Controller
{
    public function index()
    {
        $homeImages = HomeImage::latest()->get();
        return view('admin.home_images.index', compact('homeImages'));
    }

    public function create()
    {
        return view('admin.home_images.create');
    }

    public function store(HomeImageRequest $request)
    {
        $data = $request->validated() ;
        if ($request->hasFile("image")) {
            $saveImage = new SaveImageTo3Path(request()->file('image'),true);
            $fileName = $saveImage->saveImages('home-images');
            $data['image'] = $fileName ;
        }
        HomeImage::create($data);
        return redirect()->route('home-images.index')->with('success', 'Home Image created successfully.');
    }

    public function edit(HomeImage $homeImage)
    {
        return view('admin.home_images.edit', compact('homeImage'));
    }

    public function update(HomeImageRequest $request, HomeImage $homeImage)
    {
        $data = $request->validated() ;
        if ($request->hasFile("image")) {
            $saveImage = new SaveImageTo3Path(request()->file('image'),true);
            $fileName = $saveImage->saveImages('home-images');
            SaveImageTo3Path::deleteImage($homeImage->image,'home-images');
            $data['image'] = $fileName;
        }
        $homeImage->update($data);
        return redirect()->route('home-images.index')->with('success', 'Home Image updated successfully.');
    }

    public function destroy( $id)
    {
        try {
            if( request('id')){
                request()->validate([
                    'id' => 'array|min:1|',
                    'id.*' => 'exists:home_images,id'
                ]);
                $ids =  request('id') ;

                $ids = is_array(   $ids ) ?    $ids  : [ $ids ];
                HomeImage::whereIn('id',$ids)->delete();
                if(request()->ajax()){
                    return response()->json(['message'=>trans('home.your_items_deleted_successfully')]);
                }
                return redirect()->back()->with('success',trans('home.your_items_deleted_successfully'));
            }elseif($homeImage = HomeImage::find($id)){

                $homeImage->delete();
                if(request()->ajax()){
                    return response()->json(['message'=>trans('home.your_item_deleted_successfully')]);
                }
                return redirect()->back()->with('success',trans('home.your_item_deleted_successfully'));
            }
            return redirect()->back()->withErrors(trans('home.not_found'));
        } catch (Exception $ex) {

            if(request()->ajax()){
                return response()->json( Helper::messageError( trans('home.Unable to delete this item because it has related items'))->errors(),422);
            }
            return redirect()->back()->withErrors(trans('home.Unable to delete this item because it has related items'));
        }
    }
}
