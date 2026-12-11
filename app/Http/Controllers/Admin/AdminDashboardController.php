<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AdminMessage;
use App\Models\BlogPost;
use App\Models\DisclosureItem;
use App\Models\EnquiryLog;
use App\Models\EventPopup;
use App\Models\GalleryItem;
use App\Models\SiteVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        $campusId = $this->activeCampusId();
        $fiveMinutesAgo = now()->subMinutes(5);

        $totalVisits = SiteVisit::where('campus_id', $campusId)->count();
        $todayVisits = SiteVisit::where('campus_id', $campusId)->where('visited_at', '>=', today())->count();
        $uniqueVisitors = SiteVisit::where('campus_id', $campusId)->distinct('session_id')->count('session_id');
        $liveUsers = SiteVisit::where('campus_id', $campusId)
            ->where('visited_at', '>=', $fiveMinutesAgo)
            ->distinct('session_id')
            ->count('session_id');

        $totalEnquiries = EnquiryLog::where('campus_id', $campusId)->count();
        $todayEnquiries = EnquiryLog::where('campus_id', $campusId)->where('created_at', '>=', today())->count();

        $topLocations = SiteVisit::where('campus_id', $campusId)
            ->select('city', 'country', DB::raw('COUNT(*) as visits'))
            ->groupBy('city', 'country')
            ->orderByDesc('visits')
            ->limit(6)
            ->get();

        $topPages = SiteVisit::where('campus_id', $campusId)
            ->select('path', DB::raw('COUNT(*) as visits'))
            ->groupBy('path')
            ->orderByDesc('visits')
            ->limit(6)
            ->get();

        $recentEnquiries = EnquiryLog::where('campus_id', $campusId)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $unreadMessages = AdminMessage::with('sender')
            ->where('campus_id', $campusId)
            ->where('is_read', false)
            ->orderByDesc('id')
            ->get();

        $publishedBlogThisWeek = BlogPost::where('campus_id', $campusId)
            ->where('is_published', true)
            ->where('published_at', '>=', now()->startOfWeek())
            ->exists();

        return view('admin.dashboard', [
            'campus' => $this->activeCampus(),
            'achievementsCount' => Achievement::where('campus_id', $campusId)->count(),
            'disclosuresUploaded' => DisclosureItem::where('campus_id', $campusId)->whereNotNull('document_path')->count(),
            'galleryCount' => GalleryItem::where('campus_id', $campusId)->count(),
            'blogCount' => BlogPost::where('campus_id', $campusId)->count(),
            'publishedBlogThisWeek' => $publishedBlogThisWeek,
            'isMonday' => now()->isMonday(),
            'unreadMessages' => $unreadMessages,
            'activePopup' => EventPopup::where('campus_id', $campusId)->where('is_active', true)->first(),
            'totalVisits' => $totalVisits,
            'todayVisits' => $todayVisits,
            'uniqueVisitors' => $uniqueVisitors,
            'liveUsers' => $liveUsers,
            'totalEnquiries' => $totalEnquiries,
            'todayEnquiries' => $todayEnquiries,
            'topLocations' => $topLocations,
            'topPages' => $topPages,
            'recentEnquiries' => $recentEnquiries,
        ]);
    }

    public function markMessageRead(AdminMessage $adminMessage): RedirectResponse
    {
        if ((int) $adminMessage->campus_id !== (int) $this->activeCampusId()) {
            abort(403);
        }

        $adminMessage->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('status', 'Notification marked as read.');
    }
}
