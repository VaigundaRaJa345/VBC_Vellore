<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AdminActivityLog;
use App\Models\AdminMessage;
use App\Models\Campus;
use App\Models\DisclosureItem;
use App\Models\EnquiryLog;
use App\Models\EventPopup;
use App\Models\GalleryItem;
use App\Models\SiteVisit;
use App\Models\User;
use App\Services\CampusProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Super Admin access required.');
        }
    }

    public function index(): View
    {
        $this->ensureSuperAdmin();

        $fiveMinutesAgo = now()->subMinutes(5);

        $campuses = Campus::orderBy('name')->get()->map(function (Campus $campus) use ($fiveMinutesAgo) {
            $campus->achievements_count = Achievement::where('campus_id', $campus->id)->count();
            $campus->disclosures_count = DisclosureItem::where('campus_id', $campus->id)->whereNotNull('document_path')->count();
            $campus->gallery_count = GalleryItem::where('campus_id', $campus->id)->count();
            $campus->active_popup = EventPopup::where('campus_id', $campus->id)->where('is_active', true)->first();
            $campus->visits_count = SiteVisit::where('campus_id', $campus->id)->count();
            $campus->live_users = SiteVisit::where('campus_id', $campus->id)->where('visited_at', '>=', $fiveMinutesAgo)->distinct('session_id')->count('session_id');
            $campus->enquiries_count = EnquiryLog::where('campus_id', $campus->id)->count();

            return $campus;
        });

        $networkVisits = SiteVisit::count();
        $networkLiveUsers = SiteVisit::where('visited_at', '>=', $fiveMinutesAgo)->distinct('session_id')->count('session_id');
        $networkEnquiries = EnquiryLog::count();
        $topLocations = SiteVisit::select('city', 'country', DB::raw('COUNT(*) as visits'))
            ->groupBy('city', 'country')
            ->orderByDesc('visits')
            ->limit(8)
            ->get();

        return view('admin.super-dashboard', [
            'campuses' => $campuses,
            'campusAdmins' => User::with('campus')->where('role', 'admin')->orderBy('name')->get(),
            'activityLogs' => AdminActivityLog::with(['user', 'campus'])->orderByDesc('id')->limit(30)->get(),
            'sentMessages' => AdminMessage::with('campus')->orderByDesc('id')->limit(15)->get(),
            'selectedCampusId' => session('admin_campus_id', Campus::where('slug', 'vellore')->value('id')),
            'networkVisits' => $networkVisits,
            'networkLiveUsers' => $networkLiveUsers,
            'networkEnquiries' => $networkEnquiries,
            'topLocations' => $topLocations,
        ]);
    }

    public function switchCampus(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'campus_id' => ['required', 'exists:campuses,id'],
        ]);

        session(['admin_campus_id' => (int) $validated['campus_id']]);

        $campus = Campus::find($validated['campus_id']);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Switched active campus to ' . $campus->name . '.');
    }

    public function storeCampus(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:100', 'unique:campuses,slug'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'domain' => ['nullable', 'string', 'max:255'],
            'preferred_campus_value' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'admin_name' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['nullable', 'string', 'min:6'],
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['name']);
        $domain = $validated['domain'] ?? null;
        if ($domain && ! Str::startsWith($domain, ['http://', 'https://'])) {
            $domain = 'https://' . $domain;
        }

        $campus = DB::transaction(function () use ($validated, $slug, $domain) {
            $campus = Campus::create([
                'name' => $validated['name'],
                'slug' => $slug,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? 'Tamil Nadu',
                'domain' => $domain,
                'preferred_campus_value' => $validated['preferred_campus_value'] ?: $validated['name'],
                'is_active' => false, // OFF by default until Super Admin turns it ON
            ]);

            CampusProvisioner::provision($campus, [
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
            ]);

            if (! empty($validated['admin_email']) && ! empty($validated['admin_password'])) {
                User::create([
                    'name' => $validated['admin_name'] ?: ($validated['name'] . ' Admin'),
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['admin_password']),
                    'admin_password_encrypted' => $validated['admin_password'],
                    'role' => 'admin',
                    'campus_id' => $campus->id,
                ]);
            }

            return $campus;
        });

        AdminActivityLog::record('Created Campus', 'Created & cloned ' . $campus->name . ' (OFF by default)', $campus->id, $request);
        session(['admin_campus_id' => $campus->id]);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Full campus website "' . $campus->name . '" created (currently OFF — turn ON in Super Admin when ready).');
    }

    public function toggleCampus(Request $request, Campus $campus): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $campus->update(['is_active' => ! $campus->is_active]);
        $state = $campus->is_active ? 'ON (Live)' : 'OFF (Offline)';

        AdminActivityLog::record('Toggled Site Status', $campus->name . ' set to ' . $state, $campus->id, $request);

        return back()->with('status', $campus->name . ' website is now ' . $state . '.');
    }

    public function storeCampusAdmin(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'campus_id' => ['required', 'exists:campuses,id'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'admin_password_encrypted' => $validated['password'],
            'role' => 'admin',
            'campus_id' => $validated['campus_id'],
        ]);

        AdminActivityLog::record('Created Campus Admin', 'Created login ' . $validated['email'], (int) $validated['campus_id'], $request);

        return back()->with('status', 'Campus Admin account created for ' . $validated['email'] . '.');
    }

    public function destroyCampusAdmin(User $user): RedirectResponse
    {
        $this->ensureSuperAdmin();

        if ($user->isSuperAdmin()) {
            abort(403, 'Cannot delete Super Admin.');
        }

        $user->delete();

        return back()->with('status', 'Campus Admin account removed.');
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'campus_id' => ['required', 'exists:campuses,id'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        AdminMessage::create([
            'sender_id' => Auth::id(),
            'campus_id' => $validated['campus_id'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $campus = Campus::find($validated['campus_id']);
        AdminActivityLog::record('Sent Custom Message', 'To ' . $campus?->name . ': ' . $validated['subject'], (int) $validated['campus_id'], $request);

        return back()->with('status', 'Message sent to ' . ($campus?->name ?? 'campus') . ' admin.');
    }

    public function triggerMondayReminders(): RedirectResponse
    {
        $this->ensureSuperAdmin();
        Artisan::call('blog:send-monday-reminders');

        return back()->with('status', 'Monday blog reminders dispatched to active campuses without a post this week.');
    }
}
