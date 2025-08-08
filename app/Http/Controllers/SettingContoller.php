<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SettingModel;
use Illuminate\Http\Request;

class SettingContoller extends Controller
{
    //
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        dd('endpoint');
        // dd($settingModel[0]->stripe_pkey);
        $settingModel = SettingModel::all();

        return view('admin.setting.showsetting', compact('settingModel'));
    }

    public function edit()
    {
        $settingModel = SettingModel::all();
        return view('admin.setting.addsetting', compact('settingModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\SettingModel $packageModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SettingModel $settingModel)
    {
        // $validated = $this->validate($request, [
        //     "tital" => "required",
        //     "description" => "required",
        //     "price" => "required"
        // ]);
        // dd($request->all());
        $settingModel->update($request->all());

        return back()->with('message', 'item updated successfully');
    }


}