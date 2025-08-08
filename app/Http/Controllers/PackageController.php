<?php

namespace App\Http\Controllers;

use App\Models\PackageModel;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $packageModels = PackageModel::all();

        return view('admin.package.showpackage', compact('packageModels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        return view('admin.package.addpackage');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $this->validate($request, [
           // "tital" => "required",
            "description" => "required",
            //"price" => "required"
        ]);

        // PackageModel::create($request->all());
        // $user_id = $request()->session()->get('lastid');
        $title = $request->title;
        $user_id = session()->get('lastid');
        $desc = $request->description;
        $price = $request->price;
        $res = PackageModel::create([
            'user_id' => $user_id,
            'title' => $title,
            'description' => $desc,
            'price' => $price,
        ]);
        if($res){

            return back()->with('message', 'item stored successfully');
        }else{
            return back()->with('message', 'item are not stored successfully');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PackageModel $packageModel
     * @return \Illuminate\Http\Response
     */
    public function show(PackageModel $packageModel)
    {
        return view('packageModels.show', compact('packageModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PackageModel $packageModel
     * @return \Illuminate\Http\Response
     */
    public function edit(PackageModel $packageModel)
    {
        return view('admin.package.editpackage', compact('packageModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\PackageModel $packageModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PackageModel $packageModel)
    {
        $validated = $this->validate($request, [
            "tital" => "required",
            "description" => "required",
            "price" => "required"
        ]);

        $packageModel->update($validated);

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PackageModel $packageModel
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // $packageModel->delete();
        $packageModel = PackageModel::find($id)->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
