<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::select([
            'id',
            'title',
            'slug',
            'excerpt',
            'content',  // ← AÑADE ESTA LÍNEA
            'image',
            'date',
            'category'
        ])->orderBy('date', 'desc')->get();

        $posts->each(function ($post) {
            $post->image = $post->image ? asset('storage/' . $post->image) : null;
            $post->date = $post->date->format('d F Y'); // ej: 15 Enero 2026
        });

        return response()->json($posts);
    }
}