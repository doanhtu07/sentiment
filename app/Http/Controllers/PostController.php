<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $postQuery = Post::orderByDesc('posted_at');

        if ($request->has('platform')) {
            $postQuery->where('platform', $request->input('platform'));
        }

        $posts = $postQuery->paginate(10)->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
        ]);
    }
}
