<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Setting;
use App\Support\Images;
use Illuminate\Http\Request;

class TextController extends Controller
{
    public function edit()
    {
        return view('admin.texts', ['photos' => Photo::orderBy('sort')->orderByDesc('id')->get(), 'settingsPage' => false]);
    }

    public function settings()
    {
        return view('admin.texts', ['photos' => Photo::orderBy('sort')->orderByDesc('id')->get(), 'settingsPage' => true]);
    }

    public function update(Request $request)
    {
        if ($request->boolean('reset_theme')) {
            foreach (config('site.theme_keys') as $k) {
                Setting::put($k, null);
            }

            return back()->with('ok', 'Letters en kleuren staan weer op de standaard.');
        }

        foreach (config('site.groups') as $fields) {
            foreach ($fields as $key => [$label, $type]) {
                if ($type === 'photo') {
                    if ($request->hasFile("upload_$key")) {
                        $request->validate(["upload_$key" => 'image|max:20480']);
                        // Een logo blijft zoals het is (png houdt zijn doorzichtige achtergrond).
                        Setting::put($key, $key === 'logo'
                            ? $request->file("upload_$key")->store('logo', 'public')
                            : Images::store($request->file("upload_$key")));
                    } elseif ($request->filled($key)) {
                        Setting::put($key, $request->input($key));
                    }

                    continue;
                }
                if ($type === 'color' && ! preg_match('/^#[0-9a-fA-F]{6}$/', (string) $request->input($key))) {
                    continue;
                }
                if ($type === 'select' && $request->has($key) && ! array_key_exists((string) $request->input($key), config("site.options.$key", []))) {
                    continue;
                }
                if ($request->has($key)) {
                    Setting::put($key, mb_substr((string) $request->input($key), 0, 5000));
                }
            }
        }

        return back()->with('ok', 'Teksten opgeslagen. Ze staan meteen op de website.');
    }

    public function terms()
    {
        return view('admin.terms');
    }

    public function saveTerms(Request $request)
    {
        $request->validate(['terms' => 'required|string|max:30000']);
        Setting::put('terms', $request->input('terms'));

        return back()->with('ok', 'Algemene voorwaarden opgeslagen.');
    }
}
