<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Blog listing page (search + category filter + pagination)
    public function index(Request $request)
    {
        $query = Blog::published()->latest();

        if ($request->filled('category') && $request->category !== 'All Posts') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate(6)->withQueryString();

        $categories = Blog::published()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $popularPosts = Blog::published()->orderByDesc('views')->take(3)->get();

        return view('blog.index', compact('blogs', 'categories', 'popularPosts'));
    }

    // Blog detail page
    public function show(string $slug)
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        // increment views (simple counter)
        $blog->increment('views');

        $blog->load('approvedComments');

        $relatedBlogs = Blog::published()
            ->where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->take(3)
            ->get();

        $popularPosts = Blog::published()->orderByDesc('views')->take(3)->get();

        return view('blog.show', compact('blog', 'relatedBlogs', 'popularPosts'));
    }

    // Store a comment (goes to "pending" until admin approves)
    public function storeComment(Request $request, Blog $blog)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'comment' => 'required|string|max:1000',
        ]);

        BlogComment::create([
            'blog_id' => $blog->id,
            'name'    => $request->name,
            'email'   => $request->email,
            'comment' => $request->comment,
            'status'  => 'pending',
        ]);

        return back()->with('success', 'Aapka comment submit ho gaya hai, approval ke baad show hoga.');
    }
}