<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest()->get() ;

        return $this->checkData($categories) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'status' => 'numeric',
            'popular_category' => 'numeric',
            'popular_asist' => 'numeric',
            'photo' => 'nullable|image|max:2048',
            'icon' => 'nullable|image|max:1024',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('icon'))
            $requestData['icon'] = $this->upload_file('icon', 'files/categories/icons') ;
        if($request->hasFile('photo'))
            $requestData['photo'] = $this->upload_file('photo', 'files/categories/photos') ;

        $data = Category::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $data = new CategoryResource($category) ;

        return $this->checkData($data) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            // 'status' => 'numeric',
            'popular_category' => 'numeric',
            'popular_asist' => 'numeric',
        ]);

        $requestData = $request->all() ;

        $requestData = $request->all() ;

        if($request->hasFile('icon')){
            $request->validate([
                'icon' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/categories/icons/', $category->icon ) ;
            $requestData['icon'] = $this->upload_file('icon', 'files/categories/icons') ;
        }
        if($request->hasFile('photo')){
            $request->validate([
                'photo' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/categories/photos/', $category->photo ) ;
            $requestData['photo'] = $this->upload_file('photo', 'files/categories/photos') ;
        }

        $data = $category->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->unlink_file('/files/categories/icons/', $category->icon ) ;
        $this->unlink_file('/files/categories/photos/', $category->photo ) ;
        $data = $category->delete();

        return $this->checkData($data) ;
    }

}
