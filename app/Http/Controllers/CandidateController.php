<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CandidateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $adminModels = AdminModel::all();

        return view('admin.showcandidate', compact('adminModels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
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
        //dd($request);
        $validated = $this->validate($request, [
            "username" => "string|required",
            "email" => "string|unique:users,email|required",
            "password" => "string|required"
        ]);
        //dd($validated);
        $user = new AdminModel();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->city = $request->city;
        $user->password = bcrypt($request->newPassword);
        $user->save();


        // AdminModel::create($request->all());

        return back()->with('message', 'item stored successfully');
    }

//    public function dashboard(Request $request) {
//        if(Auth::check()) {
//            $user = Auth::user();
//            $status = $user->status;
//
//            if($status === 1) {
//                return view('client.client.dashboard');
//            } elseif ($status === 0) {
//                return view('admin.dashboard');
//            }
//        }
//    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function show(AdminModel $adminModel)
    {
        //dd($adminModel);
        return view('admin.addcandidate', compact('adminModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function edit(AdminModel $adminModel)
    {
        return view('adminModels.edit', compact('adminModel'));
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
        $validated = $this->validate($request, [
            "username" => "string|unique:username",
            "email" => "string|unique:email|required",
            "password" => "string|required"
        ]);

        $adminModel->update($validated);

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdminModel $adminModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(AdminModel $adminModel , $user)
    {

        $id = AdminModel::find($user);
        $id->delete();

        return back()->with('message', 'item deleted successfully');

        // DB::beginTransaction();
        // try {
        //     // Delete User
        //     AdminModel::whereId($adminModel->id)->delete();

        //     DB::commit();
        //     return redirect()->back()->with('success', 'User Deleted Successfully!.');

        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     return redirect()->back()->with('error', $th->getMessage());
        // }
    }
}
