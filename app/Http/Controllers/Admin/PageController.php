<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use Exception;

class PageController extends Controller
{

public function __construct()
    {
       $this->middleware('permission:pages');
    }

    public function index()
    {
        //
        $pages = Page::all();
        return view('admin.pages.pages',compact('pages'));
    }


    public function create()
    {
        //
        return view('admin.pages.addPage');
    }


    public function store(PageRequest $request)
    {
        $data =$request->validated() ;
        Page::create($data);
        return redirect('admin/pages')->with('success',trans('home.your_item_added_successfully'));
    }




    public function edit($id)
    {

        $page = Page::find($id);
        if($page){
            return view('admin.pages.editPage',compact('page'));
        }else{
            abort('404');
        }

    }

    public function update(PageRequest $request, $id)
    {
        $data =$request->validated() ;
        foreach(Page::BOOLEAN_COLUMN AS $boolean){
            $data[$boolean] = $data[$boolean] ?? 0;
        }
        $page = Page::find($id);
        if(!$page){
            return redirect()->back()->withErrors(trans('home.not_found'));
        }
        $page->update($data) ;
        return redirect('admin/pages')->with('success',trans('home.your_item_updated_successfully'));
    }

    public function destroy($id)
    {

        try {
            if( request('id')){
                request()->validate([
                    'id' => 'array|min:1|',
                    'id.*' => 'exists:pages,id'
                ]);
                $ids =  request('id') ;
                $ids = is_array(   $ids ) ?    $ids  : [ $ids ];
                Page::whereIn('id',$ids)->delete();
                if(request()->ajax()){
                    return response()->json(['message'=>trans('home.your_items_deleted_successfully')]);
                }
                return redirect()->back()->with('success',trans('home.your_items_deleted_successfully'));
            }elseif($page = Page::find($id)){
                $page->delete();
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
