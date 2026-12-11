<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AdminActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAchievementController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        return view('admin.achievements', [
            'achievements' => Achievement::where('campus_id', $this->activeCampusId())
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'student_grade' => ['nullable', 'string', 'max:50'],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $imageUrl = null;
        if ($request->hasFile('photo')) {
            $dir = public_path('uploads/achievements');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('photo');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imageUrl = asset('uploads/achievements/' . $filename);
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug . '-' . Str::lower(Str::random(4));

        Achievement::create([
            'campus_id' => $this->activeCampusId(),
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'student_grade' => $validated['student_grade'] ?? null,
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'featured_image_url' => $imageUrl,
            'is_published' => true,
            'published_at' => now(),
        ]);

        AdminActivityLog::record('Uploaded Achievement', $validated['title'], $this->activeCampusId(), $request);

        return back()->with('status', 'Achievement uploaded successfully.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();

        return back()->with('status', 'Achievement deleted.');
    }
}
