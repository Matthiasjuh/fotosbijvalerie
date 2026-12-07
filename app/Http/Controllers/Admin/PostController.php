<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Images;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::orderByDesc('published_at')->orderByDesc('id')->get()]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['published' => true, 'published_at' => now()])]);
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function store(Request $request)
    {
        $d = $this->data($request);
        $d['slug'] = Post::uniqueSlug($d['title']);
        $post = Post::create($d);

        return redirect()->route('admin.posts.index')->with('ok', "\"{$post->title}\" is opgeslagen.");
    }

    public function update(Request $request, Post $post)
    {
        $d = $this->data($request, $post);
        $post->update($d);

        return redirect()->route('admin.posts.index')->with('ok', "\"{$post->title}\" is opgeslagen.");
    }

    public function destroy(Post $post)
    {
        Images::delete($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('ok', 'Bericht verwijderd.');
    }

    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|image|max:20480']);

        return response()->json(['url' => Images::url(Images::store($request->file('file'), 'blog'))]);
    }

    private function data(Request $request, ?Post $post = null): array
    {
        $d = $request->validate([
            'title' => 'required|string|max:160',
            'category' => 'nullable|string|max:60',
            'excerpt' => 'nullable|string|max:400',
            'body' => 'nullable|string|max:60000',
            'published_at' => 'nullable|date',
            'image_file' => 'nullable|image|max:20480',
        ], [], ['title' => 'titel', 'image_file' => 'foto']);
        $d['published'] = $request->boolean('published');
        $d['published_at'] = $d['published_at'] ?? now();
        if ($request->hasFile('image_file')) {
            if ($post) {
                Images::delete($post->image);
            }
            $d['image'] = Images::store($request->file('image_file'), 'blog');
        }
        unset($d['image_file']);

        return $d;
    }
}
