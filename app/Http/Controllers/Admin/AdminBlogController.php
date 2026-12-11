<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminBlogController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        $campusId = $this->activeCampusId();
        $posts = BlogPost::where('campus_id', $campusId)->orderByDesc('published_at')->orderByDesc('id')->get();
        $publishedThisWeek = BlogPost::where('campus_id', $campusId)
            ->where('is_published', true)
            ->where('published_at', '>=', now()->startOfWeek())
            ->exists();

        return view('admin.blog', [
            'campus' => $this->activeCampus(),
            'posts' => $posts,
            'publishedThisWeek' => $publishedThisWeek,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $imageUrl = null;
        if ($request->hasFile('photo')) {
            $dir = public_path('uploads/blogs');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('photo');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imageUrl = asset('uploads/blogs/' . $filename);
        }

        $campusId = $this->activeCampusId();
        $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(5));

        BlogPost::create([
            'campus_id' => $campusId,
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'featured_image_url' => $imageUrl,
            'is_published' => true,
            'published_at' => now(),
        ]);

        AdminActivityLog::record('Published Blog', $validated['title'], $campusId, $request);

        return back()->with('status', 'Weekly blog post published successfully.');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        if ((int) $blogPost->campus_id !== (int) $this->activeCampusId()) {
            abort(403);
        }
        $blogPost->delete();

        return back()->with('status', 'Blog post deleted.');
    }
}
