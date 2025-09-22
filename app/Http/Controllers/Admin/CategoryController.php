<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $cate = Category::where('parent_id', null)->get();

        return view('admin.pages.categories', compact('categories', 'cate'));
    }

    public function showFormAddCategory()
    {
        return view('admin.pages.categories_add');
    }

    public function addCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        Category::create([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'description' => $request->input('description'),
            'parent_id' => $request->input('parent_id')
        ]);

        return redirect()->route('admin.categories.add')->with('success', 'Thêm danh mục mới thành công');
    }

    public function updateCategory(Request $request)
    {
        try {
            $category = Category::findOrFail($request->category_id);
            if (!$category) {
                return response()->json(['status' => false, 'message' => 'Danh mục không tồn tại.'], 404);
            }

            $category->name = $request->name;
            $category->description = $request->description;
            $category->parent_id = $request->parent_id;

            $category->save();
            return response()->json(['status' => true, 'message' => 'Cập nhật danh mục thành công!', 'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'parent_id' => $category->parent_id
            ]]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => 'loi']);
        }
    }

    public function deleteCategory(Request $request)
    {
        try {
            $category = Category::findOrFail($request->category_id);
            if (!$category) {
                return response()->json(['status' => false, 'message' => 'Danh mục không tồn tại.'], 404);
            }

            // if ($category->image) {
            //     Storage::disk('public')->delete($category->image);
            // }

            $category->delete();
            return response()->json(['status' => true, 'message' => 'Xóa danh mục thành công!']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => 'Đã có lỗi xảy ra, Vui lòng thử lại!'], 500);
        }
    }
}
