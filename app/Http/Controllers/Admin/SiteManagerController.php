<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteManager;
use Illuminate\Http\Request;

class SiteManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = SiteManager::latest()->get() ;

        return $this->checkData($data) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tag_title_ru' => 'required',
        ]);

        $data = SiteManager::create($request->all());

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(SiteManager $siteManager)
    {
        return $this->checkData($siteManager) ;
    }

    public function update(Request $request, SiteManager $siteManager)
    {
        $request->validate([
            'tag_title_ru' => 'required',
        ]);

        $data = $siteManager->update($request->all());

        return $this->checkData($data) ;
    }

    public function destroy(SiteManager $siteManager)
    {
        $data = $siteManager->delete() ;
        return $this->checkData($data) ;
    }
}
