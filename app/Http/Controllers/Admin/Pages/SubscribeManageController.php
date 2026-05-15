<?php

namespace App\Http\Controllers\Admin\Pages;

use Illuminate\Http\Request;
use App\Models\SubscribeManage;
use App\Http\Controllers\Controller;

class SubscribeManageController extends Controller
{
    public function index()
    {
        $emails = SubscribeManage::get();
        return view('admin.pages.subscribe.index', compact('emails'));
    }

    public function delete($id)
    {
        $subscription = SubscribeManage::findOrFail($id);
        $subscription->delete();

        return redirect()->back()->with('success', 'Subscribe email deleted successfully');
    }
}
