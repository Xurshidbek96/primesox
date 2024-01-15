<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = Plan::latest()->get() ;

        return $this->checkData($plans) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'price' => 'numeric',
        ]);

        $data = Plan::create($request->all());

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan)
    {
        return $this->checkData($plan) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'price' => 'numeric',
        ]);
        $requestData = $request->all();

        $data = $plan->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plan $plan)
    {
        $data = $plan->delete() ;
        return $this->checkData($data) ;
    }
}
