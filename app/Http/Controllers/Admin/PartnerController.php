<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partners = Partner::latest()->get() ;

        return $this->checkData($partners) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'nullable|file|max:2048',
        ]);
        $requestData = $request->all() ;
        if($request->hasFile('file'))
            $requestData['file'] = $this->upload_file('file', 'files/partners') ;
            
        $data = Partner::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        return $this->checkData($partner) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function partnerUpdate(Request $request, Partner $partner)
    {
        $requestData = $request->all() ;
        if($request->hasFile('file')){

            $request->validate([
                'file' => 'nullable|file|max:2048',
            ]);

            $this->unlink_file('/files/partners/', $partner->file ) ;
            $requestData['file'] = $this->upload_file('file', 'files/partners') ;
        }

        $data = $partner->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner)
    {
        $this->unlink_file('/files/partners/', $partner->file ) ;

        $data = $partner->delete();

        return $this->checkData($data) ;
    }
}
