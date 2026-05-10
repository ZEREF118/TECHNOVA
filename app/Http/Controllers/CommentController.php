<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:5|max:500',
        ]);

        // Use first user or authenticated user
        $user = auth()->user() ?? User::first();

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'content' => $validated['content'],
            'status' => 'approved',
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Comment added successfully');
    }
}
