<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function Index(Request $request){
        if($request->session()->has("admin")){
            return view("admin.dashboard");
         }

        else{
             return view("admin.login");
        }
    }


    public function Login(Request $request){

        $admin = AdminModel::where("username" , $request->name)->first();
        //dd($admin);
        if(!$admin){
            return back()->with("error","Wrong Username or Password");
        }
        if(!Hash::check($request->password, $admin->password)){
            return back()->with("error","Wrong Username or Password");
        }

        $request->session()->put("admin",$admin);
        return redirect("admin");
    }

    public function Logout(Request $request){
        $request->session()->pull("admin");
        return redirect("admin");
    }



}

