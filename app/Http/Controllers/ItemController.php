<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    // Show form
    public function create()
    {
        return view('items.create');
    }

    // Store item
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:lost,found',
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',

        ]);
        $imagePath = null;

if ($request->hasFile('image')) {
    $imagePath = $request->file('image')->store('items', 'public');
}


        Item::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'item_name' => $request->item_name,
            'description' => $request->description,
            'location' => $request->location,
            'date' => $request->date,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Item submitted and pending admin approval.');
    }
}
