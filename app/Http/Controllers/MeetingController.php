<?php

namespace App\Http\Controllers;

use App\Http\Traits\MeetingZoomTrait as TraitsMeetingZoomTrait;
use App\Mail\WelcomeMail;
use App\Models\GroupModel;
use App\Models\MeetingDetailModel;
use App\Models\MeetingModel;
use App\Models\MembersModel;
use Illuminate\Http\Request;
use app\Models\Traits\MeetingZoomTrait;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use MacsiDigital\Zoom\Meeting;
use App\Mail\Welcome;

class MeetingController extends Controller
{
    use TraitsMeetingZoomTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $meetingModels = MeetingModel::all();
        $groups = GroupModel::all();

        return view('admin.meetings.allmeetings', compact('meetingModels','groups'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $groups = GroupModel::all();
        return view('admin.meetings.addmeetings', compact('groups'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $validated = $this->validate($request, [
        //     "title" => "required",
        //     "date" => "required",
        //     "time" => "required",

        // ]);

        // MeetingModel::create($validated);
        try {
            $meeting = $this->createMeeting($request);
            //dd($meeting);
            $mdate = $request->date;
           $data = MeetingModel::create([
                'title' => $request->title,
                // 'date' => $request->date,
                'date' => $mdate,
                'time' => $request->time,
                'group_id' => $request->group_id,
                //'duration' => $request->duration,
                'meeting_id' => $meeting->id,
                'duration' => $meeting->duration,
                'password' => $meeting->password,
                'start_url' => $meeting->start_url,
                'join_url' => $meeting->join_url,
            ]);
            session()->put('date',$mdate);
            //dd($data);
            $x = MembersModel::where('group_id' , $request->group_id)->get();
            // dd($x);
            $y = explode(',',$x[0]->users_id);
            dd($y);
            $users = User::whereIn('id' , $y)->get();
            //dd($users);
             foreach ($users as  $client)
            {
             Mail::to($client->email)->send(new WelcomeMail($data));
            }

            //dd('after loop');
            return redirect()->route('meeting.index')->with('message', 'item stored successfully');
        //    return response()->json(['success'=>'Send email successfully.']);

        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MeetingModel $meetingModel
     * @return \Illuminate\Http\Response
     */
    public function show(MeetingModel $meetingModel)
    {
        return view('meetingModels.show', compact('meetingModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MeetingModel $meetingModel
     * @return \Illuminate\Http\Response
     */
    public function edit(MeetingModel $meetingModel)
    {
        return view('admin.meetings.editmeeting', compact('meetingModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\MeetingModel $meetingModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MeetingModel $meetingModel)
    {

        $validated = $this->validate($request, [
            "title" => "required",
            "date" => "required",
            "time" => "required",
            "is_active" => "required"
        ]);
        // $meetingModels = MeetingModel::all($meetingModel);
        // dd($meetingModels);

        $meetingModel->update($validated);

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MeetingModel $meetingModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(MeetingModel $meetingModel, $user)
    {

        //$meetingModel->delete();
        $id = MeetingModel::find($user);
        $id->delete();

        return back()->with('message', 'item deleted successfully');
    }

    // public function sendEmail(Request $request)
    // {
    //     dd($request->ids);
    //     $users = User::whereIn("id", $request->ids)->get();


    //      foreach ($users as $key => $user) {
    //          Mail::to($user->email)->send(new WelcomeMail($user));
    //      }

    //      return response()->json(['success'=>'Send email successfully.']);
    // }
    // public function email(Request $request){
    //     return view('emails.meeting');
    // }
}
