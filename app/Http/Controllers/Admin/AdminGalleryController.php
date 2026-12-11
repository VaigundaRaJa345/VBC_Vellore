<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGalleryController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        return view('admin.gallery', [
            'items' => GalleryItem::where('campus_id', $this->activeCampusId())->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'photo' => ['required', 'image', 'max:5120'],
        ]);

        $dir = public_path('uploads/gallery');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('photo');
        $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        GalleryItem::create([
            'campus_id' => $this->activeCampusId(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'image_path' => 'uploads/gallery/' . $filename,
        ]);

        AdminActivityLog::record('Uploaded Gallery Photo', $validated['title'] . ' (' . $validated['category'] . ')', $this->activeCampusId(), $request);

        return back()->with('status', 'Gallery photo uploaded.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $galleryItem->delete();

        return back()->with('status', 'Gallery photo deleted.');
    }
}
