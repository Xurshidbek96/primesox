<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function getAll(){
        $data['total'] = Order::count() ;
        $data['orders'] = OrderResource::collection(Order::latest()->get());

        return $this->checkData($data) ;
    }

    public function getShow($id){
        $data = new OrderResource(Order::find($id)) ;

        return $this->checkData($data) ;
    }
}
