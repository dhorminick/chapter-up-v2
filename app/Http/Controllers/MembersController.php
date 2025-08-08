<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\GroupModel;
use App\Models\MembersModel;
use App\Models\User;
use Illuminate\Http\Request;

class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$membersModels = MembersModel::all();
        $groups = GroupModel::all();
        $users = AdminModel::all();
        return view('admin.groupmembers.showgroupmembers', compact('groups','users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('membersModels.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //MembersModel::create($request->all());
        $membergroup = new MembersModel();
        $membergroup->group_id = $request->group_id;
        $arraytostring = implode(',', $request->users_id );
        $membergroup->users_id = $arraytostring;
        $membergroup->save();

        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MembersModel $membersModel
     * @return \Illuminate\Http\Response
     */
    public function show(MembersModel $membersModel)
    {
        return view('membersModels.show', compact('membersModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MembersModel $membersModel
     * @return \Illuminate\Http\Response
     */
    public function edit(MembersModel $membersModel)
    {
        return view('membersModels.edit', compact('membersModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\MembersModel $membersModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MembersModel $membersModel)
    {
        $membersModel->update($request->all());

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MembersModel $membersModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(MembersModel $membersModel)
    {
        $membersModel->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
