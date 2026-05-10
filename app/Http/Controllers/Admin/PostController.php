<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('categories', 'tags')
            ->orderByDesc('published_at')
            ->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function edit($id)
    {
        $post = Post::with('categories')->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function show($id)
    {
        $post = Post::with('categories', 'tags')->findOrFail($id);

        return view('admin.posts.show', compact('post'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        $user = User::first();
        if (! $user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@local.test',
                'password' => bcrypt('password'),
            ]);
        }

        $post = Post::create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? Str::limit($data['content'], 160),
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $data['published_at'] ?? now(),
            'user_id' => $user->id,
        ]);

        $post->categories()->sync([$data['category_id']]);
        $post->tags()->sync($data['tag_ids'] ?? []);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article créé avec succès.');
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'category_id' => 'required|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? Str::limit($data['content'], 160),
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $data['published_at'] ?? now(),
        ]);

        $post->categories()->sync([$data['category_id']]);
        $post->tags()->sync($data['tag_ids'] ?? []);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article mis à jour.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article supprimé.');
    }
}
