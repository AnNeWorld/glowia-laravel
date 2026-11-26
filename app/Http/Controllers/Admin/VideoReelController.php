<?php
// app/Http/Controllers/Admin/VideoReelController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoReel;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoReelController extends Controller
{
    public function index()
    {
        $reels = VideoReel::latest()->paginate(15);
        $products = Product::select('id', 'name')->get();
        return view('admin.reels.index', compact('reels', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'video'      => 'required|mimes:mp4,mov,avi,webm|max:51200', // 50MB
            'title'      => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $path = $request->file('video')->store('reels', 'public');

        VideoReel::create([
            'video'      => $path,
            'title'      => $request->title,
            'product_id' => $request->product_id,
            'status'     => 1,
        ]);

        return back()->with('success', 'Video uploaded successfully!');
    }

    public function toggleStatus($id)
    {
        $reel = VideoReel::findOrFail($id);
        $reel->status = !$reel->status;
        $reel->save();
        return back()->with('success', 'Status updated!');
    }

    public function destroy($id)
    {
        $reel = VideoReel::findOrFail($id);
        if ($reel->video) {
            Storage::disk('public')->delete($reel->video);
        }
        $reel->delete();
        return back()->with('success', 'Video deleted!');
    }
}