<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubCategoryResource;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subCategories = SubCategory::latest()->get() ;

        return $this->checkData($subCategories) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'status' => 'numeric',
            'disable_comments' => 'numeric',
            'featured' => 'numeric',
            'photo' => 'nullable|image|max:2048',
            'icon' => 'nullable|image|max:1024',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('icon'))
            $requestData['icon'] = $this->upload_file('icon', 'files/subCategories/icons') ;
        if($request->hasFile('photo'))
            $requestData['photo'] = $this->upload_file('photo', 'files/subCategories/photos') ;
        if($request->hasFile('imageProduct'))
            $requestData['imageProduct'] = $this->upload_file('imageProduct', 'files/subCategories/photos') ;

        $data = SubCategory::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(SubCategory $subCategory)
    {
        $data = new SubCategoryResource($subCategory) ;

        return $this->checkData($data) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubCategory $subCategory)
    {
        $request->validate([
            // 'status' => 'numeric',
            'disable_comments' => 'numeric',
            'featured' => 'numeric',
        ]);

        $requestData = $request->all() ;

        $requestData = $request->all() ;

        if($request->hasFile('icon')){
            $request->validate([
                'icon' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/subCategories/icons/', $subCategory->icon ) ;
            $requestData['icon'] = $this->upload_file('icon', 'files/subCategories/icons') ;
        }
        if($request->hasFile('photo')){
            $request->validate([
                'photo' => 'nullable|image|max:2048',
            ]);
            $this->unlink_file('/files/subCategories/photos/', $subCategory->photo ) ;
            $requestData['photo'] = $this->upload_file('photo', 'files/subCategories/photos') ;
        }

        if($request->hasFile('imageProduct')){
            $request->validate([
                'imageProduct' => 'nullable|image|max:2048',
            ]);
            $this->unlink_file('/files/subCategories/photos/', $subCategory->imageProduct ) ;
            $requestData['photo'] = $this->upload_file('imageProduct', 'files/subCategories/photos') ;
        }

        $data = $subCategory->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubCategory $subCategory)
    {
        $this->unlink_file('/files/subCategories/icons/', $subCategory->icon ) ;
        $this->unlink_file('/files/subCategories/photos/', $subCategory->photo ) ;
        $this->unlink_file('/files/subCategories/photos/', $subCategory->imageProduct ) ;

        $data = $subCategory->delete();

        return $this->checkData($data) ;
    }
}
