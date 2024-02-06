<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\SubCategoryResource;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Post;
use App\Models\SubCategory;
use App\Models\Testimonial;
use App\Models\UseCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
   public function getCategories(){
      $data = Category::latest()->get() ;
      return $this->checkData($data) ; 
   }
   public function getSubCategories(){
      $data = SubCategory::latest()->get() ;
      return $this->checkData($data) ; 
   }

   public function getShowSubCategory($id){
      $data = new SubCategoryResource(SubCategory::find($id)) ;
      return $this->checkData($data) ; 
   }

   public function getLocationPosts($location){
      $data = Post::where('location' , $location)->latest()->get() ;
      return $this->checkData($data) ;
   }
   public function getPosts(){
      $data = Post::latest()->get() ;
      return $this->checkData($data) ; 
   }
   public function getShowPost($id){
      $data = new PostResource(Post::find($id)) ;
      return $this->checkData($data) ; 
   }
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

     public function postSendMessage(Request $request){

      $request->validate([
         'email' => 'email',
      ]);
      $requestData = $request->only('name', 'email', 'message');
      $data = DB::table('messages')->insert($requestData) ;

      return $this->checkData($data) ;
     }
}
