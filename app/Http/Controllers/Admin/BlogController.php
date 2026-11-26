<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
   public function index(Request $request)
{
    $query = Blog::query();

    // Search (title / excerpt / category)
    if ($request->filled('search')) {
        $s = $request->search;
        $query->where(function ($q) use ($s) {
            $q->where('title', 'like', "%{$s}%")
              ->orWhere('excerpt', 'like', "%{$s}%")
              ->orWhere('category', 'like', "%{$s}%");
        });
    }

    // Category
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Date range (created_at)
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // Sorting
    switch ($request->get('sort')) {
        case 'oldest':
            $query->oldest();
            break;
        case 'views_desc':
            $query->orderByDesc('views');
            break;
        case 'views_asc':
            $query->orderBy('views');
            break;
        case 'title_asc':
            $query->orderBy('title');
            break;
        case 'title_desc':
            $query->orderByDesc('title');
            break;
        default:
            $query->latest();
    }

    // Per page
    $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;

    $blogs = $query->paginate($perPage)->withQueryString();

    $categories = Blog::select('category')->distinct()->orderBy('category')->pluck('category');

    $stats = [
        'total'     => Blog::count(),
        'published' => Blog::where('status', 'published')->count(),
        'draft'     => Blog::where('status', 'draft')->count(),
        'views'     => (int) Blog::sum('views'),
    ];

    return view('admin.blogs.index', compact('blogs', 'categories', 'stats'));
}
    // Create form
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Store new blog
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'category'  => 'required|string|max:100',
            'excerpt'   => 'nullable|string|max:500',
            'content'   => 'required|string',
            'read_time' => 'nullable|integer|min:1',
            'status'    => 'required|in:draft,published',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['title', 'category', 'excerpt', 'content', 'read_time', 'status']);
        $data['slug'] = Blog::generateSlug($request->title);
        $data['admin_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog create ho gaya!');
    }

    // Edit form
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // Update blog
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'category'  => 'required|string|max:100',
            'excerpt'   => 'nullable|string|max:500',
            'content'   => 'required|string',
            'read_time' => 'nullable|integer|min:1',
            'status'    => 'required|in:draft,published',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['title', 'category', 'excerpt', 'content', 'read_time', 'status']);

        // regenerate slug only if title changed
        if ($blog->title !== $request->title) {
            $data['slug'] = Blog::generateSlug($request->title, $blog->id);
        }

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog update ho gaya!');
    }

    // Delete blog
    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete(); // comments auto-delete via FK cascade

        return back()->with('success', 'Blog delete ho gaya!');
    }

    // Quick publish/draft toggle
    public function toggleStatus(Blog $blog)
    {
        $blog->status = $blog->status === 'published' ? 'draft' : 'published';
        $blog->save();

        return back()->with('success', 'Status update ho gaya!');
    }

    // ---------------- Comment moderation ----------------

    // All comments across all blogs (with filter by status)
  public function comments(Request $request)
{
    $query = BlogComment::with('blog');

    // Search (name / email / comment)
    if ($request->filled('search')) {
        $s = $request->search;
        $query->where(function ($q) use ($s) {
            $q->where('name', 'like', "%{$s}%")
              ->orWhere('email', 'like', "%{$s}%")
              ->orWhere('comment', 'like', "%{$s}%");
        });
    }

    // Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Blog-wise
    if ($request->filled('blog_id')) {
        $query->where('blog_id', $request->blog_id);
    }

    // Date range
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // Sorting
    switch ($request->get('sort')) {
        case 'oldest':
            $query->oldest();
            break;
        case 'name_asc':
            $query->orderBy('name');
            break;
        case 'name_desc':
            $query->orderByDesc('name');
            break;
        default:
            $query->latest();
    }

    // Per page
    $perPage = in_array((int) $request->per_page, [15, 25, 50, 100]) ? (int) $request->per_page : 15;

    $comments = $query->paginate($perPage)->withQueryString();

    // Blog dropdown (sirf un blogs ke jinpe comments hain)
    $blogs = Blog::whereIn('id', BlogComment::select('blog_id')->distinct())
                 ->orderBy('title')
                 ->get(['id', 'title']);

    // Stats
    $counts = BlogComment::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
    $stats = [
        'total'    => $counts->sum(),
        'pending'  => (int) ($counts['pending'] ?? 0),
        'approved' => (int) ($counts['approved'] ?? 0),
        'rejected' => (int) ($counts['rejected'] ?? 0),
    ];

    return view('admin.blogs.comments', compact('comments', 'blogs', 'stats'));
}

    public function approveComment(BlogComment $comment)
    {
        $comment->update(['status' => 'approved']);
        return back()->with('success', 'Comment approve ho gaya!');
    }

    public function rejectComment(BlogComment $comment)
    {
        $comment->update(['status' => 'rejected']);
        return back()->with('success', 'Comment reject ho gaya!');
    }

    public function destroyComment(BlogComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment delete ho gaya!');
    }
}