<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\blogModel;
use App\Models\GroupModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    //
    public function index()
    {


        $Blogs = DB::select('SELECT b.id,b.cate_id,b.title,b.description,b.image,g.title as cat_name FROM blogs  as b inner join groups as g on b.cate_id = g.id');

        return view('admin.blog.blogs', compact('Blogs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titles = GroupModel::all();
        return view('admin.blog.addblog',compact('titles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //Blogs::create($request->all());
        $file = $request->file('photo');
        if($file) {
            $img = $request->file('photo');
            $fileName         =     $file->getClientOriginalName();
            $destinationPath  =     public_path().'/photos';
            $yes              =     $img->move($destinationPath, $fileName);
        }

        $slider = new blogModel();
        $slider->cate_id = $request->group_id;
        $slider->title       = $request->name;
        $slider->description = $request->description;
        //$slider->photo    = asset('/photos/.').$fileName;
        $slider->image =  asset('photos/'.$fileName);
        $slider->Save();

        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\blogs $Blogs
     * @return \Illuminate\Http\Response
     */
    public function show(blogModel $Blogs)
    {
        return view('Blogss.show', compact('Blogs'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Blogs $Blogs
     * @return \Illuminate\Http\Response
     */
    public function edit(blogModel $Blogs)
    {
        $titles = GroupModel::all();
        return view('admin.blog.editblog', compact('Blogs','titles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Blogs $Blogs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, blogModel $Blogs)
    {
        //$Blogs->update($request->all());
        $filepath = $request->photohidden;
        $file = $request->has("photo");

        if($request->file('photo')){
         $filee = $request->file('photo');
        $fileName = $filee->getClientOriginalName();
        $destinationPath = public_path().'/photos' ;
        $yes = $filee->move($destinationPath,$fileName);
        $filepath =  asset('photos/'.$fileName);
        }
        $Blogs->cate_id = $request->group_id;
        $Blogs->title = $request->name;
        $Blogs->description = $request->description;
        $Blogs->image    = $filepath;
        $Blogs->Update();

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Blogs $Blogs
     * @return \Illuminate\Http\Response
     */
    public function destroy(blogModel $Blogs)
    {
        $Blogs->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
