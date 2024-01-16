<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = BlogResource::collection(Blog::latest()->get()) ;

        return $this->checkData($blogs) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'nullable|file|mimes:mp4,avi,flv,mov,wmv|max:4096'
        ]);
        if ($validator->fails()) {
            if(!empty($validator->errors())){
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }

        $requestData = $request->all() ;

        if($request->hasFile('file'))
            $requestData['file'] = $this->upload_file('file', 'files/blogs') ;

        $data = Blog::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        $data = new BlogResource($blog) ;

        return $this->checkData($data) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function blogUpdate(Request $request, Blog $blog)
    {

        $requestData = $request->all() ;

        if($request->hasFile('file')){
            $request->validate([
                'file' => 'nullable|image|max:4096',
            ]);
            $this->unlink_file('/files/blogs/', $blog->file ) ;
            $requestData['file'] = $this->upload_file('file', 'files/blogs') ;
        }

        $data = $blog->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $this->unlink_file('/files/blogs/', $blog->file ) ;

        $data = $blog->delete();

        return $this->checkData($data) ;
    }
}
