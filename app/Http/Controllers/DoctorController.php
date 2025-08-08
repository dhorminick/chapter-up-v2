<?php

namespace App\Http\Controllers;

use App\Models\DoctorModel;
use App\Models\GroupModel;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        
        $doctors = DoctorModel::all();

        return view('admin.doctor.showdoctor', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titles = GroupModel::all();
        return view('admin.doctor.adddoctor',compact('titles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        //DoctorModel::create($request->all());
        
        if($request->hasFile('photo')){

            $imageName = strtolower(trim($request->photo->getClientOriginalExtension()));
            $fileName = time() . rand(100, 999) . '.' . $imageName;
            $request->photo->move('dps/doctors/', $fileName);
        }

        $slider = new DoctorModel();
        $slider->name       = $request->name;
        $slider->group_id = $request->group_id;
        $slider->time = $request->time;
        $slider->date = $request->date;
        $slider->day = $request->day;
        //$slider->photo    = asset('/photos/.').$fileName;
        $slider->photo =  'dps/doctors/'. $fileName;
        $slider->Save();

        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DoctorModel $doctorModel
     * @return \Illuminate\Http\Response
     */
    public function show(DoctorModel $doctorModel)
    {
        return view('doctorModels.show', compact('doctorModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DoctorModel $doctorModel
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorModel $doctorModel)
    {
        $titles = GroupModel::all();
        return view('admin.doctor.editdoctor', compact('doctorModel','titles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\DoctorModel $doctorModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DoctorModel $doctorModel)
    {
        //$doctorModel->update($request->all());
        if($request->hasFile('photo')){

            $imageName = strtolower(trim($request->photo->getClientOriginalExtension()));
            $fileName = time() . rand(100, 999) . '.' . $imageName;
            $request->photo->move('dps/doctors/', $fileName);
        }
        $doctorModel->name    = $request->name;
        $doctorModel->group_id = $request->group_id;
        $doctorModel->time = $request->time;
        $doctorModel->date = $request->date;
        $doctorModel->day = $request->day;
        $doctorModel->photo =  'dps/doctors/'. $fileName;
        $doctorModel->Update();

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DoctorModel $doctorModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(DoctorModel $doctorModel)
    {
        $doctorModel->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
