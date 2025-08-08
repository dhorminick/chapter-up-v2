<?php

namespace App\Http\Controllers;

use App\Models\FeatureModel;
use App\Models\PackageModel;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $featureModels = FeatureModel::all();

        return view('admin.feature.showfeature', compact('featureModels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $packages = PackageModel::all();
        return view('admin.feature.addfeature', compact('packages'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $this->validate($request, [
            "package_id" => "required",
            "feature" => "required"
        ]);

        FeatureModel::create($validated);

        return back()->with('message', 'item stored successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FeatureModel $featureModel
     * @return \Illuminate\Http\Response
     */
    public function show(FeatureModel $featureModel)
    {
        return view('featureModels.show', compact('featureModel'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FeatureModel $featureModel
     * @return \Illuminate\Http\Response
     */
    public function edit(FeatureModel $featureModel)
    {
        return view('featureModels.edit', compact('featureModel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\FeatureModel $featureModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FeatureModel $featureModel)
    {
        $validated = $this->validate($request, [
            "package_id" => "required",
            "feature" => "required"
        ]);

        $featureModel->update($validated);

        return back()->with('message', 'item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FeatureModel $featureModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(FeatureModel $featureModel)
    {
        $featureModel->delete();

        return back()->with('message', 'item deleted successfully');
    }
}
