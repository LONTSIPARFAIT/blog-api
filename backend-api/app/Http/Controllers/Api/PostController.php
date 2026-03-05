<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string',
            'content' => 'required',
            'image' => 'nullable|image:jpeg,png,jpg,svg|max:2048',
        ]);

        $imagePath = null;

        // traitement de l'image
        if($request->hasFile('image')) {
            // on stoke dans le dossier 'posts' du disque 'public'
            // laravel genere un nom unique automatiquement 
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // la creation en base de données
        $post = Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title), 
            'content' => $request->content,
            'image_path' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Post creer avec success',
            'posts' => $post
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
