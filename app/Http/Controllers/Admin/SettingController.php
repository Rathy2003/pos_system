<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\Store;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();  // Assuming you have a Settings model; adjust as needed
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|unique:stores,name,' . auth()->user()->store_id . ',id|max:255',
            'currency' => 'required|string|max:10',
        ]);

        $store = Store::find(auth()->user()->store_id);
        $store->name = $validated['store_name'];
        $store->save();


        return back()->with('success', 'Settings updated successfully.');
    }
} 