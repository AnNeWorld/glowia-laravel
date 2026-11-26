<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;

class SliderController extends Controller
{
    // =========================================
    // SHOW SLIDER PAGE
    // =========================================
    public function index()
    {
        $slides = Slider::latest()->get();

        return view('slider', compact('slides'));
    }


public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'status'      => 'required',
        'image'       => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,avi,webm|max:20480', // 20MB tak
    ]);

    $slider = new Slider();

    $slider->title       = $request->title;
    $slider->description = $request->description;
    $slider->status      = $request->status;

    if ($request->hasFile('image')) {

        $file = $request->file('image');

        // TYPE DETECT (image ya video)
        $mime = $file->getMimeType();
        $slider->type = str_starts_with($mime, 'video') ? 'video' : 'image';

        $fileName = time() . '_' . rand(1111, 9999) . '.' . $file->getClientOriginalExtension();

        $destinationPath = public_path('uploads/slider');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $fileName);

        $slider->image = $fileName;
    }

    $slider->save();

    return redirect()->back()->with('success', 'Slider Added Successfully');
}

public function update(Request $request, $id)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'status'      => 'required',
        'image'       => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov,avi,webm|max:20480',
    ]);

    $slider = Slider::findOrFail($id);

    $slider->title       = $request->title;
    $slider->description = $request->description;
    $slider->status      = $request->status;

    if ($request->hasFile('image')) {

        if ($slider->image && file_exists(public_path('uploads/slider/' . $slider->image))) {
            unlink(public_path('uploads/slider/' . $slider->image));
        }

        $file = $request->file('image');

        $mime = $file->getMimeType();
        $slider->type = str_starts_with($mime, 'video') ? 'video' : 'image';

        $fileName = time() . '_' . rand(1111, 9999) . '.' . $file->getClientOriginalExtension();

        $destinationPath = public_path('uploads/slider');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $fileName);

        $slider->image = $fileName;
    }

    $slider->save();

    return redirect()->back()->with('success', 'Slider Updated Successfully');
}



    // =========================================
    // DELETE SLIDER
    // =========================================
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        // DELETE IMAGE
        if (
            $slider->image &&
            file_exists(public_path('uploads/slider/' . $slider->image))
        ) {
            unlink(public_path('uploads/slider/' . $slider->image));
        }

        $slider->delete();

        return redirect()->back()->with('success', 'Slider Deleted Successfully');
    }
}