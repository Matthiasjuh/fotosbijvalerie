<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Support\Images;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $cat = $request->query('categorie');

        return view('admin.photos', [
            'photos' => Photo::when($cat && isset(config('site.photo_pages')[$cat]), fn ($q) => $q->whereJsonContains('pages', $cat))
                ->when($cat && ! isset(config('site.photo_pages')[$cat]), fn ($q) => $q->where('category', $cat))->orderBy('sort')->orderByDesc('id')->get(),
            'cat' => $cat,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:40',
            'files.*' => 'image|max:20480',
            'category' => ['required', Rule::in(config('site.categories'))],
            'pages' => 'nullable|array',
            'pages.*' => [Rule::in(array_keys(config('site.photo_pages')))],
        ], [], ['files' => "foto's", 'files.*' => 'foto']);
        foreach ($request->file('files') as $f) {
            Photo::create(['path' => Images::store($f), 'category' => $request->category, 'alt' => $request->category.'shoot door '.\App\Models\Setting::get('site_name'), 'in_portfolio' => $request->boolean('in_portfolio', true), 'pages' => array_values($request->input('pages', []))]);
        }

        return back()->with('ok', count($request->file('files'))." foto('s) toegevoegd.");
    }

    public function update(Request $request, Photo $photo)
    {
        $d = $request->validate([
            'category' => ['required', Rule::in(config('site.categories'))],
            'alt' => 'nullable|string|max:200',
            'sort' => 'nullable|integer|min:0|max:9999',
            'pages' => 'nullable|array',
            'pages.*' => [Rule::in(array_keys(config('site.photo_pages')))],
        ]);
        $d['pages'] = array_values($request->input('pages', []));
        $d['in_portfolio'] = $request->boolean('in_portfolio');
        $d['sort'] = $d['sort'] ?? 0;
        $photo->update($d);

        return back()->with('ok', 'Foto opgeslagen.');
    }

    public function destroy(Photo $photo)
    {
        Images::delete($photo->path);
        $photo->delete();

        return back()->with('ok', 'Foto verwijderd.');
    }
}
