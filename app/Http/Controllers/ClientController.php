<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminModel;
use App\Models\SettingModel;
use App\Models\SubscriptionModel;
use App\Models\DoctorModel;
use App\Models\GroupModel;
use App\Models\blogModel;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Stripe;


class ClientController extends Controller
{
    public function Index(Request $request)
    {
        $data = blogModel::all();
        $doc_id = $request->session()->get('doctorLastid');
        $doctorCheck = AdminModel::where('id', '=', $doc_id)->first();
        if ($doctorCheck) {
            return view('client.doctor.doctor-dashboard',compact('data'));
        } else {
            if ($request->session()->has("admin")) {
                $value = $request->session()->get('admin');
                //dd($value->id);
                $data = AdminModel::find($value->id);
                // return view("client.dashboard.dashboardblog",compact('data'));
                return redirect('blog');
            } else {
                return view("client.signin");
                //dd("hellow");
            }
        }
         if ($request->session()->has("admin")) {
             $value = $request->session()->get('admin');
             //dd($value->id);
//             $data = AdminModel::find($value->id);
             // return view("client.dashboard.dashboardblog",compact('data'));
             return redirect('blog');
         } else {
             return view("client.signin");
             //dd("hellow");
         }
    }

    public function registration()
    {

        //        return view('admin.addcandidate');

        return view('client.register');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
        $validated = $request->validate([
            "username" => "string|required",
            "email" => "email|required|unique:users,email",
            "mobile" => "required",
            "city" => "required",
            "password" => "required",
            "cpassword" => "required"
        ]);
        if (!$validated) {
            return redirect('register', array('error' => $validated));
        } else {
            if ($request->password === $request->cpassword) {
                // // dd($validated);


                $user = new AdminModel();
                $user->username = $request->username;
                $user->email = $request->email;
                $user->mobile = $request->mobile;
                $user->city = $request->city;
                $user->password = bcrypt($request->password);
                $user->save();
                $lastId = $user->id;

                session()->put('lastid', $lastId);
                session()->put('uname', $request->username);
                
                // User::create($request->all());

                return redirect()->route('ques.form')->with('success', 'User Created Successfully');
                // ->with('lastid',$lastId);

            } else {
                return view('client.register')->with('cpwd', 'password did not match');
            }
        }
    }


    public function Login(Request $request)
    {   
                     

        $doctor = AdminModel::where('email', '=', $request->username)->first();
                
    
    
        if(!empty($doctor) ) {
            session()->put('model' , $doctor);
        if (!Hash::check($request->password, $doctor->password))
         {
                         
            return view('client.doctor.doctor-dashboard');
        } else {
            $setting = SettingModel::get()->first();
            Stripe\Stripe::setApiKey($setting->stripe_skey);
            $stripe = new \Stripe\StripeClient($setting->stripe_skey);
            $this->validate($request, [
                'username' => 'string|required',
                'password' => 'string|required'
            ]);

            $client = AdminModel::where("email", $request->username)->first();
            if (!$client) {
                return back()->with("error", "Invalid Email or Password!");
            } else if (!Hash::check($request->password, $client->password)) {


                return back()->with("error", "Wrong Password!");
            } else {

                $sub = SubscriptionModel::where("user_id", $client->id)->first();
                if (!is_null($sub)) {
                    $usstatus = $sub->status;
                    $usid = $sub->subscription_id;
                    $sstatus = $stripe->subscriptions->retrieve($usid)->status;
                    if ($sstatus == "trialing" || $sstatus == "active") {
                        if ($usstatus != $sstatus) {
                            $sub->status = $sstatus;
                            $sub->update();
                        }
                        $request->session()->put("admin", $client);
                        return redirect("client");
                    }
                } else {
                    return back()->with("error", "Please check your subscription status!");
                }
            }
        }
        // $setting = SettingModel::get()->first();
        // Stripe\Stripe::setApiKey($setting->stripe_skey);
        // $stripe = new \Stripe\StripeClient($setting->stripe_skey);
        // $this->validate($request, [
        //     'username' => 'string|required',
        //     'password' => 'string|required'
        // ]);

        // $client = AdminModel::where("email", $request->username)->first();
        // if (!$client) {
        //     return back()->with("error", "Invalid Email or Password!");
        // } else if (!Hash::check($request->password, $client->password)) {


        //     return back()->with("error", "Wrong Password!");
        // } else {

        //     $sub = SubscriptionModel::where("user_id", $client->id)->first();
        //     if (!is_null($sub)) {
        //         $usstatus = $sub->status;
        //         $usid = $sub->subscription_id;
        //         $sstatus = $stripe->subscriptions->retrieve($usid)->status;
        //         if ($sstatus == "trialing" || $sstatus == "active") {
        //             if ($usstatus != $sstatus) {
        //                 $sub->status = $sstatus;
        //                 $sub->update();
        //             }
        //             $request->session()->put("admin", $client);
        //             return redirect("client");
        //         }
        //     } else {
        //         return back()->with("error", "Please check your subscription status!");
        //     }
        // }
        // end here
    }else{
        
            return back()->with("error", "Invalid Email or Password!");
    }
}

    public function Logout(Request $request)
    {
        $request->session()->pull("admin");
        return redirect("login");
    }

    public function Doctors(Request $request)
    {
        $catagory = session()->get('cat');
        $doctors = DB::table('groups')
            ->join('doctor', function ($join) use ($catagory) {
                $join->on('groups.id', '=', 'doctor.group_id')
                    ->where('doctor.group_id', '=', $catagory);
            })
            ->limit(2)
            ->inRandomOrder()
            ->get();
        return view('client.doctor', compact('doctors'));
    }

    // Doctor Registration

    public function DoctorRegistration()
    {
        return view('client.doctor.register');
    }
    public function DoctorStore(Request $request)
    {
        // dd($request);
        $validated = $request->validate([
            "username" => "string|required",
            "email" => "email|required|unique:users,email",
            "mobile" => "required",
            "city" => "required",
            "password" => "required",
            "cpassword" => "required"
        ]);
        if (!$validated) {
            return redirect('register', array('error' => $validated));
        } else {
            if ($request->password === $request->cpassword) {
                // // dd($validated);


                $user = new AdminModel();
                $user->username = $request->username;
                $user->email = $request->email;
                $user->mobile = $request->mobile;
                $user->city = $request->city;
                $user->password = bcrypt($request->password);
                $user->user_type = 2;
                $user->save();
                $DoctorLastId = $user->id;
                $groupId = $user->id;

                session()->put('doctorLastid', $DoctorLastId);
                session()->put('doctorUname', $request->username);
                session()->put('doctor_id' , $groupId);
                // User::create($request->all());

                return redirect()->route('doctor.groups')->with('success', 'Doctor Created Successfully');
                // ->with('lastid',$lastId);

            } else {
                return view('client.doctor.register')->with('cpwd', 'password did not match');
            }
        }
    }
    public function DoctorGroups()
    {
        $groups = GroupModel::all();
        return view('client.doctor.doctor-group', compact('groups'));
    }
    public function DoctorGroupsStore(Request $req)
    {
        $cat_id = $req->id;
        $user_id = session()->get('doctorLastid');
        $user = AdminModel::where('id', $user_id)->first();
        $user->category_id = $cat_id;
        $category_id = $user->category_id;
        $dcat = session()->put('d_cat', $category_id);
        $user->update();
        // if($user){
        //     return redirect()->route('doctor.availability'.$dcat)->with("success","Category Added");
        // }else{
        //     return redirect()->back()->with("Error","Sorry");
        // }
    }

    // set doctor availability date and time

    public function DoctorAvailability()
    {
        return view('client.doctor.doctor-availability');
    }
    public function DoctorAvailabilityStore(Request $req)
    {
        $doc_id = session()->get('doctorLastid');
        $doctor = AdminModel::where('id', '=', $doc_id)->first();
        $setAvailablity = new DoctorModel();
        $setAvailablity->name = $doctor->username;
        $setAvailablity->group_id = session()->get('d_cat');
        $setAvailablity->time = $req->time;
        $setAvailablity->date = $req->date;
        $setAvailablity->save();
        if ($setAvailablity) {
            return redirect()->route('index.signin')->with("success", "Availability Created Successfully");
        } else {
            return redirect()->back()->with("error", "Availability has not been created successfully");
        }
    }

    // Doctor Dashboard
    public function DoctorshowBlog()
    {
        $data = blogModel::all();
        return view("client.doctor.doctor-dashboard", compact('data'));

        // dd($data->title);

    }
    public function DoctorblogDetail($bid)
    {
        $all = blogModel::all();
        $data = blogModel::find($bid);
        // dd($data->id);
        return view("client.doctor.doctor-blog-detail", compact('data', 'all'));

        // dd($data->title);

    }
}
