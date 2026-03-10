<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyUserModuleRequest;
use App\Http\Requests\StoreLandingPageSliderRequest;

use App\Models\LandingPageSlider;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LandingPageSliderController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('user_module_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $sliderData = LandingPageSlider::all();
        return view('admin.landing_page_slider.index', compact('sliderData'));
    }

    public function create()
    {
        //abort_if(Gate::denies('user_module_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.landing_page_slider.create');
    }

    public function store(StoreLandingPageSliderRequest $request)
    {
        //dd($request->all());
        $slidersData = LandingPageSlider::create($request->all());
        return redirect()->route('admin.landing-page-slider.index')->with('success', 'LandingPageSlider created successfully.');
    }

    public function edit(LandingPageSlider $landingPageSlider)
    {
        return view('admin.landing_page_slider.edit', compact('landingPageSlider'));
    }

    public function update(Request $request,$id)
    {

        $this->validate(request(), [
            'description' => 'required',
            'sort_order' => 'required',
            
        ], [
            'description.required' => 'Please Write or update descrption',
            'sort_order.required' => 'Please update sort order',
        ]);

        try {
            $pageSlider = LandingPageSlider::find($id);
            $pageSlider->update([
                'description' => $request->description,
                'sort_order' => $request->sort_order,
                'title' => $request->title,
                'url' => $request->url,
                'rec_status' => $request->rec_status,
                'updated_by' =>auth()->user()->id
            ]);

            $pageSlider->save();
        } catch (\Exception $e) {
            $notification = array(
                'message' => $e->getMessage(),
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }    

        return redirect()->route('admin.landing-page-slider.index');
    }

    public function show(LandingPageSlider $landingPageSlider)
    {
        dd($landingPageSlider);
    }

    public function destroy(LandingPageSlider $landingPageSlider)
    {
        $landingPageSlider->delete();
        return back();
    }

   
}
