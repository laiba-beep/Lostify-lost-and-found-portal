<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class PublicItemController extends Controller
{
    // 🏠 Public Homepage
    public function home()
    {
        $items = Item::where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        return view('public.home', compact('items'));
    }

    // 📦 Public items listing + search
    public function index(Request $request)
    {
        $query = Item::where('status', 'approved');

        if ($request->filled('q')) {
            $query->where('item_name', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $items = $query->latest()->paginate(9)->withQueryString();

        return view('public.items.index', compact('items'));
    }

    // 🔍 Item details
    public function show(Item $item)
    {
        if ($item->status !== 'approved') {
            abort(404);
        }

        return view('public.items.show', compact('item'));
    }
}
