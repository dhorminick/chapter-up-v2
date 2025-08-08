<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FeatureModel;
use App\Models\GroupModel;
use App\Models\PackageModel;

class FrontendController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$body_class = '';

        // return view('dashboard', compact('body_class'));
        $groups = GroupModel::all();
        $packages = PackageModel::all();
        $features = FeatureModel::all();
        return view('client.index', compact('groups','packages','features'));
    }

}
