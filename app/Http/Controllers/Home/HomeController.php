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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * HomeController handles public-facing content and data
 * 
 * This controller provides functionality for:
 * - Managing categories and subcategories
 * - Handling posts and blogs
 * - Managing plans and use cases
 * - Handling testimonials and FAQs
 * - Processing contact messages
 */
class HomeController extends Controller
{
    /**
     * Get all categories ordered by latest
     *
     * @return JsonResponse
     */
    public function getCategories(): JsonResponse
    {
        $categories = Category::latest()->get();
        return $this->checkData($categories);
    }

    /**
     * Get all subcategories ordered by latest
     *
     * @return JsonResponse
     */
    public function getSubCategories(): JsonResponse
    {
        $subCategories = SubCategory::latest()->get();
        return $this->checkData($subCategories);
    }

    /**
     * Get specific subcategory by ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getShowSubCategory(int $id): JsonResponse
    {
        $subCategory = SubCategory::find($id);
        
        if (!$subCategory) {
            return response()->json([
                'status' => false,
                'message' => 'Subcategory not found'
            ], 404);
        }

        $subCategoryResource = new SubCategoryResource($subCategory);
        return $this->checkData($subCategoryResource);
    }

    /**
     * Get posts filtered by location
     *
     * @param string $location
     * @return JsonResponse
     */
    public function getLocationPosts(string $location): JsonResponse
    {
        $posts = Post::where('location', $location)
            ->latest()
            ->get();
            
        return $this->checkData($posts);
    }

    /**
     * Get all posts ordered by latest
     *
     * @return JsonResponse
     */
    public function getPosts(): JsonResponse
    {
        $posts = Post::latest()->get();
        return $this->checkData($posts);
    }

    /**
     * Get specific post by ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getShowPost(int $id): JsonResponse
    {
        $post = Post::find($id);
        
        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found'
            ], 404);
        }

        $postResource = new PostResource($post);
        return $this->checkData($postResource);
    }

    /**
     * Get all plans ordered by latest
     *
     * @return JsonResponse
     */
    public function getPlans(): JsonResponse
    {
        $plans = Plan::latest()->get();
        return $this->checkData($plans);
    }

    /**
     * Get all use cases ordered by latest
     *
     * @return JsonResponse
     */
    public function getUseCases(): JsonResponse
    {
        $useCases = UseCase::latest()->get();
        return $this->checkData($useCases);
    }

    /**
     * Get all testimonials/reviews ordered by latest
     *
     * @return JsonResponse
     */
    public function getReviews(): JsonResponse
    {
        $testimonials = Testimonial::latest()->get();
        return $this->checkData($testimonials);
    }

    /**
     * Get all blogs ordered by latest
     *
     * @return JsonResponse
     */
    public function getBlogs(): JsonResponse
    {
        $blogs = Blog::latest()->get();
        return $this->checkData($blogs);
    }

    /**
     * Get specific blog by model binding
     *
     * @param Blog $blog
     * @return JsonResponse
     */
    public function getShowBlog(Blog $blog): JsonResponse
    {
        if (!$blog->exists) {
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        $blogResource = new BlogResource($blog);
        return $this->checkData($blogResource);
    }

    /**
     * Get all FAQs ordered by latest
     *
     * @return JsonResponse
     */
    public function getFaqs(): JsonResponse
    {
        $faqs = Faq::latest()->get();
        return $this->checkData($faqs);
    }

    /**
     * Process and store contact message
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postSendMessage(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $messageData = $request->only('name', 'email', 'message');
        $messageData['created_at'] = now();
        
        $inserted = DB::table('messages')->insert($messageData);

        if (!$inserted) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send message'
            ], 500);
        }

        return $this->checkData([
            'message' => 'Message sent successfully'
        ]);
    }
}
