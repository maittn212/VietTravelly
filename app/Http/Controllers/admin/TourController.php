<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tours = Tour::orderBy('id', 'desc')->paginate(10);
        return view('admin.tours.list', compact('tours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tours.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'quantity' => 'nullable|integer|min:0',
            'price_adult' => 'required|numeric|min:0',
            'price_child' => 'nullable|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'itinerary' => 'nullable|string',
        ],
    [
        'title.required' => 'Vui lòng nhập tiêu đề tour.',
        'price_adult.required' => 'Vui lòng nhập giá.',
        'status.required' => 'The status field is required.',
        'thumbnail.image' => 'The thumbnail must be an image file.',
        'thumbnail.mimes' => 'The thumbnail must be a file of type: jpeg, png, jpg, gif, webp.',
        'thumbnail.max' => 'The thumbnail may not be greater than 2MB.',
    ]);
    
        $data = $request->all();

        // Upload ảnh nếu có
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['thumbnail'] = $filename;
        }

        Tour::create($data);

        return redirect()->route('admin.tours.list')->with('success', 'Tour added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tour $tour)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tour $tour)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tour $tour)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tour $tour)
    {
        //
    }
}
