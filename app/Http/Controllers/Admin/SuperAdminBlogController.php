<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\AdminMessage;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SuperAdminBlogController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Super Admin access required.');
        }
    }

    public function index(Request $request): View
    {
        $this->ensureSuperAdmin();

        $status = $request->query('status', 'pending');
        $query = BlogPost::with(['campus', 'author'])->orderByDesc('id');

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        return view('admin.super-blogs', [
            'posts' => $query->get(),
            'activeStatus' => $status,
            'pendingCount' => BlogPost::where('status', 'pending')->count(),
            'approvedCount' => BlogPost::where('status', 'approved')->count(),
            'rejectedCount' => BlogPost::where('status', 'rejected')->count(),
        ]);
    }

    public function approve(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $blogPost->update([
            'status' => 'approved',
            'is_published' => true,
            'rejection_reason' => null,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'published_at' => $blogPost->published_at ?? now(),
        ]);

        AdminMessage::create([
            'sender_id' => Auth::id(),
            'campus_id' => $blogPost->campus_id,
            'subject' => 'Blog Approved: ' . $blogPost->title,
            'message' => 'Your blog post "' . $blogPost->title . '" has been approved by Super Admin and is now live on your campus website.',
            'is_read' => false,
        ]);

        AdminActivityLog::record('Approved Blog', $blogPost->title, $blogPost->campus_id, $request);

        return back()->with('status', 'Blog "' . $blogPost->title . '" approved and published live.');
    }

    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'approve_now' => ['nullable', 'boolean'],
        ]);

        $approve = $request->boolean('approve_now');

        $blogPost->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'video_url' => $validated['video_url'] ?? $blogPost->video_url,
            'status' => $approve ? 'approved' : $blogPost->status,
            'is_published' => $approve ? true : $blogPost->is_published,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'published_at' => $approve ? ($blogPost->published_at ?? now()) : $blogPost->published_at,
        ]);

        AdminActivityLog::record('Edited Blog', $blogPost->title, $blogPost->campus_id, $request);

        return back()->with('status', 'Blog "' . $blogPost->title . '" updated' . ($approve ? ' and published live.' : '.'));
    }

    public function reject(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $blogPost->update([
            'status' => 'rejected',
            'is_published' => false,
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        AdminMessage::create([
            'sender_id' => Auth::id(),
            'campus_id' => $blogPost->campus_id,
            'subject' => 'Blog Rejected: ' . $blogPost->title,
            'message' => 'Reason: ' . $validated['rejection_reason'],
            'is_read' => false,
        ]);

        AdminActivityLog::record('Rejected Blog', $blogPost->title . ' — ' . $validated['rejection_reason'], $blogPost->campus_id, $request);

        return back()->with('status', 'Blog "' . $blogPost->title . '" rejected and campus admin notified.');
    }
}
