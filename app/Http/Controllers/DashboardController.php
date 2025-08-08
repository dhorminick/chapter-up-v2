<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request, AdminModel $user) {
        if(Auth::check()) {
            $user = Auth::user();
            $status = $user->status;

            if($status === 1) {
                return view('client.client.dashboard');
            } elseif ($status === 2) {
                return view('admin.dashboard');
            }
        }
    }
}
