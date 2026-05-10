<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $posts = Post::with('categories')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('blog.index', compact('categories', 'posts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $categories = Category::orderBy('name')->get();
        $posts = $category->posts()
            ->with('categories')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->get();

        return view('blog.category', compact('category', 'categories', 'posts'));
    }

    public function show($id)
    {
        $post = Post::with('categories', 'comments.user')
            ->where('status', 'published')
            ->findOrFail($id);

        $categories = Category::orderBy('name')->get();

        return view('blog.show', compact('post', 'categories'));
    }

    public function about()
    {
        $categories = Category::orderBy('name')->get();

        return view('blog.about', compact('categories'));
    }

    public function contact()
    {
        $categories = Category::orderBy('name')->get();

        return view('blog.contact', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:180',
            'message' => 'required|string|min:10',
        ]);

        Log::info('Contact message', [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return redirect()->route('contact')
            ->with('success', 'Votre message a bien été envoyé. Merci !');
    }
}
