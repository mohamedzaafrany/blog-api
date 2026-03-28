<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    // عرض كل البوستات
    public function index()
    {
        return Post::all();
    }

    // إضافة بوست جديد
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'author' => 'required',
            'category' => 'required',
            'status' => 'required|in:draft,published'
        ]);

        $post = Post::create($request->all());

        return response()->json($post, 201);
    }

    // عرض بوست واحد
    public function show($id)
    {
        return Post::findOrFail($id);
    }

    // تعديل بوست
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'author' => 'required',
            'category' => 'required',
            'status' => 'required|in:draft,published'
        ]);

        $post->update($request->all());

        return response()->json($post);
    }

    // حذف بوست
    public function destroy($id)
    {
        Post::destroy($id);

        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }
}