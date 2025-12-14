<?php
namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Exception;

class AnnouncementController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $announcements = Announcement::all();
        return view('admin.announcements.index', compact('announcements'));
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('admin.announcements.create');
    }

    // Store a newly created resource in storage
    public function store(AnnouncementRequest $request)
    {
        Announcement::create($request->validated());
        return redirect()->back()
            ->with('success', __("home.your_item_added_successfully"));
    }



    // Show the form for editing the specified resource
    public function edit( $id)
    {
        $announcement = Announcement::find($id);
        return view('admin.announcements.edit', compact('announcement'));
    }

    // Update the specified resource in storage
    public function update(AnnouncementRequest $request, $id)
    {
        $announcement = Announcement::find($id);
        $announcement->update($request->validated());
        return redirect()->back()
        ->with('success', __("home.your_item_updated_successfully"));
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {

        try {
            if( request('id')){
                request()->validate([
                    'id' => 'array|min:1|',
                    'id.*' => 'exists:announcements,id'
                ]);
                $ids =  request('id') ;
                $ids = is_array(   $ids ) ?    $ids  : [ $ids ];
                Announcement::whereIn('id',$ids)->delete();
                if(request()->ajax()){
                    return response()->json(['message'=>trans('home.your_items_deleted_successfully')]);
                }
                
                return redirect()->back()->with('success',trans('home.your_items_deleted_successfully'));
            }elseif($announcement = Announcement::find($id)){
                $announcement->delete();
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
