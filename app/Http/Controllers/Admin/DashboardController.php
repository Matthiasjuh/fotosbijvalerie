<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Shoot;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'open' => Inquiry::where('handled', false)->count(),
            'latest' => Inquiry::latest()->take(5)->get(),
            'counts' => [
                'Shoots' => Shoot::count(),
                'Blogberichten' => Post::count(),
                "Foto's" => Photo::count(),
            ],
        ]);
    }
}
