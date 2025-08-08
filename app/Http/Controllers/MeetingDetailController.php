<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\GroupModel;
use App\Models\MeetingDetailModel;
use App\Models\MeetingModel;
use App\Models\User;
use Illuminate\Http\Request;

class MeetingDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$meetingDetailModels = MeetingDetailModel::all();
        $titals = MeetingModel::all();
        $users = AdminModel::all();
        //dd($users);

        return view('admin.meetingdetails.allmeetingdetail', compact('titals','users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('meetingDetailModels.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $users = MeetingModel::all();

        $validated = $this->validate($request, [
            "meeting_id" => "required",
            "users_id" => "required",
        ]);

         //dd($validated);
        //MeetingDetailModel::create($validated);
        $meetingdetail = new MeetingDetailModel();
        $meetingdetail->meeting_id = $request->meeting_id;
         $arraytostring = implode(',', $request->users_id );
         $meetingdetail->users_id = $arraytostring;
        $meetingdetail->save();


        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MeetingDetailModel $meetingDetailModel
     * @return \Illuminate\Http\Response
     */
    public function show(MeetingDetailModel $meetingDetailModel)
    {
        return view('meetingDetailModels.show', compact('meetingDetailModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MeetingDetailModel $meetingDetailModel
     * @return \Illuminate\Http\Response
     */
    public function edit(MeetingDetailModel $meetingDetailModel)
    {
        return view('meetingDetailModels.edit', compact('meetingDetailModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\MeetingDetailModel $meetingDetailModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MeetingDetailModel $meetingDetailModel)
    {
        $validated = $this->validate($request, [
            "meeting_id" => "required",
            "users_id" => "required",
            "usaer_id" => "required"
        ]);

        $meetingDetailModel->update($validated);

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MeetingDetailModel $meetingDetailModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(MeetingDetailModel $meetingDetailModel)
    {
        $meetingDetailModel->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
