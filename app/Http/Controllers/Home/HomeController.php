<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Testimonial;
use App\Models\UseCase;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function getPlans(){
       $data = Plan::latest()->get() ;
       return $this->checkData($data) ; 
    }

    public function getUseCases(){
        $data = UseCase::latest()->get() ;
        return $this->checkData($data) ; 
     }

     public function getreviews(){
        $data = Testimonial::latest()->get() ;
        return $this->checkData($data) ; 
     }
     public function getblogs(){
        $data = Blog::latest()->get() ;
        return $this->checkData($data) ; 
     }

     public function getShowBlog(Blog $blog){

        if (!$blog)
            return response()->json(['data' => 'Undefined blog']) ;
        $data = new BlogResource($blog) ;
        return $this->checkData($data) ;

     }

     public function getfaqs(){
        $data = Faq::latest()->get() ;
        return $this->checkData($data) ; 
     }

     public function createOrder(Request $request){
      return $request ;
     }
}
