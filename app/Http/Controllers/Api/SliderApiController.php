<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slider;

class SliderApiController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', 1)
            ->latest()
            ->get();

        $data = $sliders->map(function ($slider) {

            return [
                'id'          => $slider->id,
                'title'       => $slider->title,
                'description' => $slider->description,
                'type'        => $slider->type,
                'image'       => url('uploads/slider/' . $slider->image),
            ];

        });

        return response()->json([
            'success' => true,
            'message' => 'Sliders fetched successfully',
            'data'    => $data,
        ]);
    }
}