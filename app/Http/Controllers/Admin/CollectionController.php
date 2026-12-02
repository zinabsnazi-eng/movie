<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use App\Models\Collection;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::with('movie')->get();

        return view('Admin.collections.index', compact('collections'));
    }

    public function create()
    {
        $movies = Movie::all();

        return view('Admin.collections.create', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3'],
            'movie_id' => ['required', 'exists:movies,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('image', 'public');
        }

        Collection::create($validated);

        return redirect()->route('collection.index')
            ->with('status', 'با موفقیت ثبت شد.');
    }

    public function show(string $id)
    {
        return redirect()->route('collection.index');
    }

    public function edit(string $id)
    {
        $collections = Collection::findOrFail($id);
        $movies = Movie::all();

        return view('Admin.collections.edit', compact('collections', 'movies'));
    }

    public function update(Request $request, string $id)
    {
        $collections = Collection::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3'],
            'movie_id' => ['required', 'exists:movies,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($collections->image) {
                Storage::disk('public')->delete($collections->image);
            }

            $validated['image'] = $request->file('image')->store('image', 'public');
        } else {
            unset($validated['image']);
        }

        $collections->update($validated);

        return redirect()->route('collection.index')
            ->with('status', 'با موفقیت ویرایش شد.');
    }

    public function destroy(string $id)
    {
        $collections = Collection::findOrFail($id);

        if ($collections->image) {
            Storage::disk('public')->delete($collections->image);
        }

        $collections->delete();

        return redirect()->route('collection.index')
            ->with('status', 'کالکشن با موفقیت حذف شد.');
    }
}