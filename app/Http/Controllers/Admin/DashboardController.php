<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Shoot;
use App\Support\SiteLock;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'locked' => SiteLock::on(),
            'open' => Inquiry::where('handled', false)->count(),
            'latest' => Inquiry::latest()->take(5)->get(),
            'counts' => [
                'Shoots' => Shoot::count(),
                'Blogberichten' => Post::count(),
                "Foto's" => Photo::count(),
            ],
        ]);
    }

    public function lock(Request $request)
    {
        $on = $request->boolean('on');
        SiteLock::set($on);

        return back()->with('ok', $on ? 'Je website staat weer op slot. Bezoekers zien de binnenkort-pagina.' : 'Het slot is eraf! Je website is nu voor iedereen te zien.');
    }
}
