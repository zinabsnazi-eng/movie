<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
{
    $galleries = Gallery::with('movie')->get();
    $movies = Movie::all();

    return view('Admin.gallery.index', compact('galleries', 'movies'));
}

    public function create()
    {
        $movies = Movie::all();

        return view('Admin.gallery.create', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3'],
            'movie_id' => ['required', 'exists:movies,id'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['image'] = $request->file('image')->store('image', 'public');
        $validated['status'] = $request->boolean('status');

        Gallery::create($validated);

        return redirect()->route('gallery.index')
            ->with('status', 'تصویر گالری با موفقیت ثبت شد.');
    }

    public function show(string $id)
    {
        return redirect()->route('gallery.index');
    }

    public function edit(string $id)
    {
        $gallery = Gallery::findOrFail($id);
        $movies = Movie::all();

        return view('Admin.gallery.edit', compact('gallery', 'movies'));
    }

    public function update(Request $request, string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3'],
            'movie_id' => ['required', 'exists:movies,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }

            $validated['image'] = $request->file('image')->store('image', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['status'] = $request->boolean('status');

        $gallery->update($validated);

        return redirect()->route('gallery.index')
            ->with('status', 'تصویر گالری با موفقیت ویرایش شد.');
    }

    public function destroy(string $id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('gallery.index')
            ->with('status', 'تصویر گالری با موفقیت حذف شد.');
    }
}
