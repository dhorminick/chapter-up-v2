<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GroupModel;
use App\Models\FeatureModel;
use App\Models\PackageModel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $groups = GroupModel::all();
        $packages = PackageModel::all();
        $features = FeatureModel::all();
        return view('client.index', compact('groups','packages','features'));
    }

    public function terms() {
        return view('client.terms_and_condition');
    }

    public function about() {
        return view('client.about');
    }

    public function signin() {
        return view('client.signin');
    }

    public function signup() {
        return view('client.register');
    }

    public function faq() {
        return view('client.faq');
    }

    public function price() {
        $packages = PackageModel::all();
        $features = FeatureModel::all();
        return view('client.price', compact('packages','features'));
    }

    public function meet() {
        return view('client.meet');
    }

    public function privacy() {
        return view('client.privacy');
    }

    public function group() {
        $groups = GroupModel::all();
        return view('client.group', compact('groups'));
    }

    public function contact() {
        return view('client.contact-us');
    }

}
