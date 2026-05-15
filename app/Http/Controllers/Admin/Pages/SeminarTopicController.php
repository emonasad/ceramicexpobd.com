<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\SeminarTopic;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\SeminarTopicRequest;

class SeminarTopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $seminarTopics = SeminarTopic::get();
        return view('admin.pages.seminartopic.index', compact('seminarTopics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.seminartopic.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SeminarTopicRequest $request)
    {
        SeminarTopic::create($request->all());
        return redirect()->route('seminar-topic.create')->with('success', 'Seminar topic created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SeminarTopic $seminarTopic)
    {
        return view('admin.pages.seminartopic.edit', compact('seminarTopic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SeminarTopicRequest $request, SeminarTopic $seminarTopic)
    {
        $seminarTopic->update($request->all());
        return redirect()->back()->with('success', 'Seminar topic updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SeminarTopic $seminarTopic)
    {
        $seminarTopic->delete();
        return back()->with('success', 'Seminar topic deleted successfully');
    }
}
