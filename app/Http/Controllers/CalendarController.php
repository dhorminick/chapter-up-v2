<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Calendar;
use App\Models\MeetingModel;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {

        $meetings = DB::table('meetings')->select('title', 'date')->get();
        if ($request->ajax()) {

            $data = Calendar::whereDate('start', '>=', $request->start)
                ->whereDate('end',   '<=', $request->end)
                ->get(['id', 'title', 'start', 'end']);
            return response()->json($data);
        }

        return view('client.dashboard.calendar', compact('meetings'));
    }
    public function ajax(Request $request)
    {
        // dd($request->all());

        switch ($request->type) {
            case 'add':
                $event = Calendar::create([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);

                return response()->json($event);
                break;

            case 'update':
                $event = Calendar::find($request->id)->update([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);

                return response()->json($event);
                break;

            case 'delete':
                $event = Calendar::find($request->id)->delete();
                return response()->json($event);
                break;

            default:
                # code...
                break;
        }
    }
}