<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::latest()->get() ;

        return $this->checkData($faqs) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'quession_ru' => 'required',
        ]);

        $data = Faq::create($request->all());

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Faq $faq)
    {
        return $this->checkData($faq) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faq $faq)
    {
        $request->validate([
            'quession_ru' => 'required',
        ]);

        $data =$faq->update($request->all());

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        $data = $faq->delete() ;
        return $this->checkData($data) ;
    }
}
