<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function detail($slug)
    {
        $post = Post::with('category', 'user', 'comments')->where('slug', $slug)->firstOrFail();
        $relatedPosts = Post::with('category', 'user')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();
        return view('client.pages.post_detail', compact('post', 'relatedPosts'));
    }

    public function comment(Request $request, $postId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Comment::create([
            'post_id' => $postId,
            'author_name' => $request->name,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Bình luận đã được gửi!');
    }

    public function listByCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $categoryIds = Category::where('id', $category->id)
            ->orWhere('parent_id', $category->id)
            ->pluck('id');

        $posts = Post::with('category')
            ->whereIn('category_id', $categoryIds)
            ->latest()
            ->paginate(10);

        return view('client.pages.post_list', compact('category', 'posts'));
    }
}
