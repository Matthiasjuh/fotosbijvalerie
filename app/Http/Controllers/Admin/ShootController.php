<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shoot;
use App\Support\Images;
use Illuminate\Http\Request;

class ShootController extends Controller
{
    public function index()
    {
        return view('admin.shoots.index', ['shoots' => Shoot::orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.shoots.form', ['shoot' => new Shoot(['active' => true, 'sort' => (Shoot::max('sort') ?? 0) + 1])]);
    }

    public function edit(Shoot $shoot)
    {
        return view('admin.shoots.form', compact('shoot'));
    }

    public function store(Request $request)
    {
        $shoot = Shoot::create($this->data($request));

        return redirect()->route('admin.shoots.index')->with('ok', "\"{$shoot->name}\" is toegevoegd.");
    }

    public function update(Request $request, Shoot $shoot)
    {
        $shoot->update($this->data($request, $shoot));

        return redirect()->route('admin.shoots.index')->with('ok', "\"{$shoot->name}\" is opgeslagen.");
    }

    public function destroy(Shoot $shoot)
    {
        Images::delete($shoot->image);
        $shoot->delete();

        return redirect()->route('admin.shoots.index')->with('ok', 'Shoot verwijderd.');
    }

    private function data(Request $request, ?Shoot $shoot = null): array
    {
        $d = $request->validate([
            'name' => 'required|string|max:120',
            'price' => 'required|string|max:60',
            'features' => 'nullable|string|max:3000',
            'note' => 'nullable|string|max:1000',
            'sort' => 'nullable|integer|min:0|max:999',
            'image_file' => 'nullable|image|max:20480',
        ], [], ['name' => 'naam', 'price' => 'prijs', 'image_file' => 'foto']);
        $d['active'] = $request->boolean('active');
        $d['sort'] = $d['sort'] ?? 0;
        if ($request->hasFile('image_file')) {
            if ($shoot) {
                Images::delete($shoot->image);
            }
            $d['image'] = Images::store($request->file('image_file'));
        }
        unset($d['image_file']);

        return $d;
    }
}
