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
        $posts = BlogPost::where('campus_id', $campusId)->orderByDesc('id')->get();
        $publishedThisWeek = BlogPost::where('campus_id', $campusId)
            ->where('created_at', '>=', now()->startOfWeek())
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
            'gallery_photos' => ['nullable', 'array'],
            'gallery_photos.*' => ['image', 'max:5120'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:25600'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'article_url' => ['nullable', 'url', 'max:500'],
            'article_label' => ['nullable', 'string', 'max:120'],
        ]);

        $dir = public_path('uploads/blogs');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $imageUrl = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imageUrl = asset('uploads/blogs/' . $filename);
        }

        $galleryUrls = [];
        if ($request->hasFile('gallery_photos')) {
            foreach ($request->file('gallery_photos') as $idx => $gFile) {
                $gName = time() . '-' . $idx . '-' . Str::slug(pathinfo($gFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $gFile->getClientOriginalExtension();
                $gFile->move($dir, $gName);
                $galleryUrls[] = asset('uploads/blogs/' . $gName);
            }
        }

        $videoPath = null;
        if ($request->hasFile('video_file')) {
            $vFile = $request->file('video_file');
            $vName = time() . '-vid-' . Str::slug(pathinfo($vFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $vFile->getClientOriginalExtension();
            $vFile->move($dir, $vName);
            $videoPath = 'uploads/blogs/' . $vName;
        }

        $links = [];
        foreach ([
            ['Instagram', $validated['instagram_url'] ?? null],
            ['Facebook', $validated['facebook_url'] ?? null],
            ['YouTube', $validated['youtube_url'] ?? null],
            [$validated['article_label'] ?? 'Related Article', $validated['article_url'] ?? null],
        ] as [$label, $url]) {
            if (! empty($url)) {
                $links[] = ['label' => $label, 'url' => $url];
            }
        }

        $campusId = $this->activeCampusId();
        $isSuperAdmin = (bool) Auth::user()?->isSuperAdmin();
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
            'gallery_images' => $galleryUrls ?: null,
            'video_path' => $videoPath,
            'video_url' => $validated['video_url'] ?? null,
            'external_links' => $links ?: null,
            'is_published' => $isSuperAdmin,
            'status' => $isSuperAdmin ? 'approved' : 'pending',
            'reviewed_by' => $isSuperAdmin ? Auth::id() : null,
            'reviewed_at' => $isSuperAdmin ? now() : null,
            'published_at' => $isSuperAdmin ? now() : null,
        ]);

        AdminActivityLog::record(
            $isSuperAdmin ? 'Published Blog' : 'Submitted Blog for Approval',
            $validated['title'],
            $campusId,
            $request
        );

        return back()->with('status', $isSuperAdmin
            ? 'Blog post approved and published live.'
            : 'Blog submitted for Super Admin approval! It will go live once approved.');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        if (! Auth::user()?->isSuperAdmin() && (int) $blogPost->campus_id !== (int) $this->activeCampusId()) {
            abort(403);
        }
        $blogPost->delete();

        return back()->with('status', 'Blog post deleted.');
    }
}
