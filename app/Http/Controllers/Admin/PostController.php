<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->get() ;

        return $this->checkData($posts) ;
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
            $requestData['icon'] = $this->upload_file('icon', 'files/posts/icons') ;
        if($request->hasFile('photo'))
            $requestData['photo'] = $this->upload_file('photo', 'files/posts/photos') ;

        $data = Post::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $data = new PostResource($post) ;

        return $this->checkData($data) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function postUpdate(Request $request, Post $post)
    {
        $request->validate([
            // 'status' => 'numeric',
            'popular_category' => 'numeric',
            'popular_asist' => 'numeric',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('icon')){
            $request->validate([
                'icon' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/posts/icons/', $post->icon ) ;
            $requestData['icon'] = $this->upload_file('icon', 'files/posts/icons') ;
        }
        if($request->hasFile('photo')){
            $request->validate([
                'photo' => 'nullable|image|max:1024',
            ]);
            $this->unlink_file('/files/posts/photos/', $post->photo ) ;
            $requestData['photo'] = $this->upload_file('photo', 'files/posts/photos') ;
        }

        $data = $post->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->unlink_file('/files/posts/icons/', $post->icon ) ;
        $this->unlink_file('/files/posts/photos/', $post->photo ) ;

        $data = $post->delete();

        return $this->checkData($data) ;
    }
}
