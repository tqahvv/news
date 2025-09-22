<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class PostController extends Controller
{
    public function showFormAddPost()
    {
        $categories = Category::where('parent_id', null)->get();
        return view('admin.pages.posts_add', compact('categories'));
    }

    public function addPost(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $slug = Str::slug($request->title) . '-' . time();
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('storage/uploads/news'), $filename);
            $imagePath = 'uploads/news/' . $filename;
        }

        Post::create([
            'user_id' => Auth::guard('admin')->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'featured_image' => $imagePath,
        ]);

        return redirect()->route('admin.post.add')->with('success', 'Thêm sản phẩm thành công.');
    }

    public function index()
    {
        $posts = Post::with('category')->get();
        $categories = Category::where('parent_id', null)->get();
        return view('admin.pages.posts', compact('posts', 'categories'));
    }

    public function updatePost(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $post = Post::findOrFail($request->post_id);

        if ($request->hasFile('image')) {
            $featuredImage = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $featuredImage->getClientOriginalExtension();

            $featuredImage->move(public_path('storage/uploads/news'), $filename);

            if ($post->featured_image && file_exists(public_path('storage/' . $post->featured_image))) {
                unlink(public_path('storage/' . $post->featured_image));
            }

            $post->featured_image = 'uploads/news/' . $filename;
        }


        $post->title = $request->title;
        $post->category_id = $request->category_id;
        $post->excerpt = $request->excerpt;
        $post->content = $request->content;
        $post->save();

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật bài viết thành công.',
            'data' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'category_name' => $post->category->name,
                'excerpt' => Str::limit($post->excerpt, 50, '...'),
                'content' => Str::limit($post->content, 100, '...'),
                'salt' => $post->status,
                'featured_image_url' => $post->featured_image_url,
            ],
        ]);
    }


    public function deletePost(Request $request)
    {
        try {
            $post = Post::findOrFail($request->post_id);
            if ($post->featured_image && file_exists(public_path('storage/' . $post->featured_image))) {
                unlink(public_path('storage/' . $post->featured_image));
            }

            $post->delete();

            return response()->json(['status' => true, 'message' => 'Xóa bài viết thành công!']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => 'Đã có lỗi xảy ra, Vui lòng thử lại!'], 500);
        }
    }
}
