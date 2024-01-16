<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials = Testimonial::latest()->get() ;

        return $this->checkData($testimonials) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'status' => 'numeric',
            'featured' => 'numeric',
            'photo' => 'nullable|image|max:2048',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('photo'))
            $requestData['photo'] = $this->upload_file('photo', 'files/testimonials/photos') ;

        $data = Testimonial::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial)
    {
        return $this->checkData($testimonial) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function testimonialUpdate(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            // 'status' => 'numeric',
            'featured' => 'numeric',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('photo')){
            $request->validate([
                'photo' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/testimonials/photos/', $testimonial->photo ) ;
            $requestData['photo'] = $this->upload_file('photo', 'files/testimonials/photos') ;
        }

        $data = $testimonial->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial)
    {
        $this->unlink_file('/files/testimonials/photos/', $testimonial->photo ) ;
        $data = $testimonial->delete();

        return $this->checkData($data) ;
    }
}
