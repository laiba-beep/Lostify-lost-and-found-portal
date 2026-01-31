<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $items = Item::where('user_id', Auth::id())->latest()->get();

        return view('user.dashboard', compact('items'));
    }
}
