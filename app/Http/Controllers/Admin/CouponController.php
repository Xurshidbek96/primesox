<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CouponResource;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = CouponResource::collection(Coupon::latest()->get()) ;

        return $this->checkData($coupons) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'discount' => 'numeric',
        ]);

        $data = Coupon::create($request->all());

        return $this->checkData($data) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Coupon $coupon)
    {
        $data = new CouponResource($coupon) ;

        return $this->checkData($coupon) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'discount' => 'numeric',
        ]);
        $requestData = $request->all();

        $data = $coupon->update($requestData);

        return $this->checkData($data) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        $data = $coupon->delete() ;
        return $this->checkData($data) ;
    }
}
