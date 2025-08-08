<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\blogModel;
use Illuminate\Http\Request;
use DB;

class UserDashboardController extends Controller
{

    public function showBlog(){
      
        $data = blogModel::all();
        return view('client.dashboard.dashboardblog',compact('data'));

    }
    public function blogDetail($bid){
        $all = blogModel::all();
        $data = blogModel::find($bid);
        // dd($data->id);
        return view("client.dashboard.blog-detail",compact('data','all'));

        // dd($data->title);


    }
    public function chat(){
        // dd(Auth::id());
        return view("client.dashboard.chat");

    }
    public function inbox(){
        return view('client.dashboard.inbox');
    }
}
