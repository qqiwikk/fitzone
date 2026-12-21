<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePhotoRequest;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public const PER_PAGE = 6;

    public function index(Request $request): View
    {
        $category = $request->query('category');

        if (! array_key_exists((string) $category, Photo::CATEGORIES)) {
            $category = null;
        }

        $photos = Photo::inCategory($category)
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('gallery.index', [
            'photos' => $photos,
            'categories' => Photo::CATEGORIES,
            'category' => $category,
        ]);
    }

    public function show(Photo $photo): View
    {
        return view('gallery.show', ['photo' => $photo->load('user')]);
    }

    public function create(): View
    {
        return view('gallery.create', ['categories' => Photo::CATEGORIES]);
    }

    public function store(StorePhotoRequest $request): RedirectResponse
    {
        $photo = $request->user()->photos()->create([
            'category' => $request->validated('category'),
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'image_path' => $request->file('image')->store('photos', 'public'),
        ]);

        return redirect()->route('gallery.show', $photo)->with('status', 'Фото добавлено в галерею.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        Gate::authorize('delete', $photo);

        $photo->deleteWithImage();

        return redirect()->route('gallery.index')->with('status', 'Фото удалено.');
    }
}
