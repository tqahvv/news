<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $sections = [
            'news'          => 1,
            'worlds'        => 6,
            'business'      => 7,
            'sports'        => 8,
            'healths'       => 12,
            'entertainments' => 16,
        ];

        $data = [];

        foreach ($sections as $key => $categoryId) {
            $data[$key] = $this->getSectionData($categoryId);
        }

        return view('client.pages.home', $data);
    }

    private function getSectionData($categoryId)
    {
        $featured = Post::with('category', 'comments')
            ->where('is_featured', 1)
            ->where('category_id', $categoryId)
            ->first();

        $subCategories = Category::where('parent_id', $categoryId)->get();

        $posts = Post::with('category', 'comments')
            ->where('is_featured', 0)
            ->where(function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId)
                    ->orWhereHas('category', function ($q2) use ($categoryId) {
                        $q2->where('parent_id', $categoryId);
                    });
            })
            ->take(3)
            ->get();

        return [
            'featured' => $featured,
            'subCategories' => $subCategories,
            'posts' => $posts,
        ];
    }
}
