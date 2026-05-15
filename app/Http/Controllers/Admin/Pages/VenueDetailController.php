<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\VenueDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\VenueDetailRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;

class VenueDetailController extends Controller
{
    use MediaUploadingTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $venue = VenueDetail::first();
        return view('admin.pages.venue.index', compact('venue'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VenueDetailRequest $request)
    {
        $data = $request->validated();
        $venue = VenueDetail::first();
        if ($venue) {
            $venue->update($data);

            if (!$venue->image || $request->input('image') !== $venue->image->file_name) {
                if ($request->input('image', false)) {
                    $venue->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
                }
            }
        } else {

            $data['slug'] = VenueDetail::generateUniqueSlug($data['name']);
            $insert = VenueDetail::create($data);

            if ($request->input('image', false)) {
                $insert->addMedia(storage_path('tmp/uploads/' . basename($request->input('image'))))->toMediaCollection('image');
            }
        }



        return redirect()->route('venue-details.index')->with('success', 'Venue details added successfully');
    }
}
