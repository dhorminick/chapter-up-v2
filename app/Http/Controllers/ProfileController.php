<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $value = $request->session()->get('admin');
        //dd($value->id);
        $adminModels = AdminModel::find($value->id);
        // dd($adminModels);
        //$data = AdminModel::find($value->id);
        //dd($adminModels->id);
        return view('client.dashboard.profile.showprofile', compact('adminModels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('adminModels.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        AdminModel::create($request->all());

        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function show(AdminModel $adminModel)
    {
        return view('adminModels.show', compact('adminModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function edit(AdminModel $adminModel)
    {
        return view('client.dashboard.profile.editprofile', compact('adminModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AdminModel $adminModel)
    {
        //$adminModel->update($request->all());
        $filepath = $request->photohidden;
        $file = $request->has("photo");

        if($request->file('photo')){

         $filee = $request->file('photo');

        $fileName = $filee->getClientOriginalName();
        $destinationPath = public_path().'/photos' ;
        $yes = $filee->move($destinationPath,$fileName);
        //$filepath =  asset('/photos/').$fileName;
        $filepath =  asset('photos/'.$fileName);

        }
        $adminModel->username = $request->username;
        $adminModel->email = $request->email;
        $adminModel->mobile = $request->mobile;
        $adminModel->city = $request->city;
        //$adminModel->password = Hash::make($request->newPassword);
        $adminModel->photo    = $filepath;
        $adminModel->Update();

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(AdminModel $adminModel)
    {
        $adminModel->delete();

        return back()->with('message', 'item deleted successfully');
    }

    public function showpassword(Request $request){

        $value = $request->session()->get('admin');
        $admin = AdminModel::find($value->id);
        //$data = AdminModel::find($value->id);

        return view('client.dashboard.profile.changepassword',compact('admin'));
    }

    public function updatepassword(Request $request){
        $this->validate($request, [

            'oldpassword' => 'required',
            'newpassword' => 'required',
            'password_confirmation' => 'required'
            ]);


            $value = $request->session()->get('admin');
            $adminModel = AdminModel::find($value->id);
           $hashedPassword = $adminModel->password;

           if (Hash::check($request->oldpassword , $hashedPassword )) {

            echo('hellow');

             if (!Hash::check($request->newpassword , $hashedPassword)) {

                  $users =AdminModel::find($value->id);
                  $users->password = bcrypt($request->newpassword);
                  //AdminModel::where( 'id' , $users->id)->update( array( 'password' =>  $users->password));
                    $users->update();
                  session()->flash('message','password updated successfully');
                  return redirect()->back();
                }

                else{
                      session()->flash('message','new password can not be the old password!');
                      return redirect()->back();
                    }

                }

              else{
                   session()->flash('message','old password doesnt matched ');
                   return redirect()->back();
                 }
    }
}
