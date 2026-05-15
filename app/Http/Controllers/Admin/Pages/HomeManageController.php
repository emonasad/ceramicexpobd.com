<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\HomeExpoRequest;

class HomeManageController extends Controller
{
    public function index()
    {
        $page = Page::where('name', 'home')->first();
        $content = $page ? $page->content : [];
        return view('admin.pages.home.index', compact('content'));
    }

    public function save(HomeExpoRequest $request)
    {
        $data = $request->validated();

        $page = Page::updateOrCreate(
            ['name' => 'home'],
            ['content' => $data]
        );

        return redirect()->back()->with('success', 'Home manage data successfully saved');
    }
}
