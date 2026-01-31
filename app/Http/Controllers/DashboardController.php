<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Item;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
    'totalUsers'     => User::count(),
    'pendingItems'   => Item::where('status', 'pending')->count(),
    'approvedItems'  => Item::where('status', 'approved')->count(),
    'lostItems'      => Item::where('type', 'lost')->count(),
    'foundItems'     => Item::where('type', 'found')->count(),
    ]);

    }
}
