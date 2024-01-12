<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::latest()->get() ;

        return $this->checkData($tags) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->all();

        $data = Tag::create($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        return $this->checkData($tag) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $requestData = $request->all();

        $data = $tag->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $data = $tag->delete() ;
        return $this->checkData($data) ;
    }
}
