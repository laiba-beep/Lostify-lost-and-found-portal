<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Support\Str;
use App\Models\ItemMatch;

class ItemApprovalController extends Controller
{
    public function pending()
    {
        $items = Item::where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.items.pending', compact('items'));
    }
    public function approve(Item $item)
{
    $item->update(['status' => 'approved']);

    // 🔥 AUTO MATCH LOGIC
    if ($item->type === 'found') {

        $lostItems = Item::where('status', 'approved')
            ->where('type', 'lost')
            ->where('item_name', 'like', '%' . $item->item_name . '%')
            ->get();

        foreach ($lostItems as $lost) {
            ItemMatch::create([
                'lost_item_id' => $lost->id,
                'found_item_id' => $item->id,
            ]);
        }
    }

    return back()->with('success', 'Item approved & matches generated.');
}

public function matches()
{
    $matches = ItemMatch::with(['lostItem', 'foundItem'])
        ->where('status', 'suggested')
        ->get();

    return view('admin.items.matches', compact('matches'));
}


public function destroy(Item $item)
{
    $item->delete();

    return redirect()->back()->with('success', 'Item rejected and deleted.');
}
public function approved()
{
    $items = Item::where('status', 'approved')
        ->latest()
        ->get();

    return view('admin.items.approved', compact('items'));
}


}
