<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(): View
    {
        return view('explore.index', [
            'users' => User::query()->latest()->paginate(50),
        ]);
    }
}