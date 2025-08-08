<?php

namespace App\Http\Controllers;

use App\Models\GroupModel;
use Illuminate\Http\Request;
use Validator;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $groupModels = GroupModel::all();

        return view('admin.groups.showgroup', compact('groupModels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.groups.addgroup');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request->all());
        // $validated = $this->validate($request, [
        //     "title" => "required",
        //     "description" => "required",
        //     "photo"    => "required|photo|mimes:jpeg,png,jpg,gif|max:2048",
        // ]);

        $file = $request->file('photo');
        if($file) {
            $img = $request->file('photo');
            $fileName         =     $file->getClientOriginalName();
            $destinationPath  =     '/var/www/html/photos';
            $yes              =     $img->move($destinationPath, $fileName);
        }

        $slider = new GroupModel();
        $slider->title       = $request->title;
        $slider->description = $request->description;
        //$slider->photo    = asset('/photos/').$fileName;
        $slider->photo    = asset('photos/'.$fileName);
        $slider->Save();
       // GroupModel::create($request->all());

        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\GroupModel $groupModel
     * @return \Illuminate\Http\Response
     */
    public function show(GroupModel $groupModel)
    {
        return view('groupModels.show', compact('groupModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GroupModel $groupModel
     * @return \Illuminate\Http\Response
     */
    public function edit(GroupModel $groupModel)
    {
        return view('admin.groups.editgroup', compact('groupModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\GroupModel $groupModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GroupModel $groupModel)
    {
       // dd($request->all());
       // $groupModel->update($request->all());


       
        $filepath = $request->photohidden;
        $file = $request->has("photo");
        $filee = $request->file('photo');
        $fileName = $filee->getClientOriginalName();
      //  echo $fileName;
      //   die;
        $destinationPath = '/var/www/html/photos' ;
        
        $yes = $filee->move($destinationPath,$fileName);
      
        //$filepath =  asset('/photos/').$fileName;
        $filepath =  asset('photos/'.$fileName);

        
        $groupModel->title       = $request->title;
        $groupModel->description = $request->description;
        $groupModel->photo    = $filepath;
        $groupModel->Update();
       // $groupModel->update($request->all());

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GroupModel $groupModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(GroupModel $groupModel)
    {
        $groupModel->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
