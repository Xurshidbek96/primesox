<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UseCase;
use Illuminate\Http\Request;

class UseCaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = UseCase::latest()->get() ;

        return $this->checkData($data) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'status' => 'numeric',
            'icon' => 'nullable|image|max:2048',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('icon'))
            $requestData['icon'] = $this->upload_file('icon', 'files/use_cases') ;

        $data = UseCase::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(UseCase $useCase)
    {
        return $this->checkData($useCase) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function useCaseUpdate(Request $request, UseCase $useCase)
    {
        $requestData = $request->all() ;

        if($request->hasFile('icon')){
            $request->validate([
                'icon' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/use_cases/', $useCase->icon) ;
            $requestData['icon'] = $this->upload_file('icon', 'files/use_cases') ;
        }

        $data = $useCase->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UseCase $useCase)
    {
        $this->unlink_file('/files/use_cases/', $useCase->icon ) ;
        $data = $useCase->delete();

        return $this->checkData($data) ;
    }
}
