<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\CampusBanner;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminHomeController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        $campusId = $this->activeCampusId();
        $g = fn (string $key, ?string $default = '') => SiteSetting::getValue($key, $default, $campusId);

        return view('admin.home-builder', [
            'campus' => $this->activeCampus(),
            'banners' => CampusBanner::where('campus_id', $campusId)->orderBy('sort_order')->orderBy('id')->get(),
            'settings' => [
                'campus_name' => $g('campus_name', config('campus.name')),
                'campus_short_name' => $g('campus_short_name', config('campus.short_name')),
                'campus_logo' => $g('campus_logo', 'images/vbc-logo.png'),
                'campus_whatsapp' => $g('campus_whatsapp', config('campus.whatsapp')),
                'campus_maps_url' => $g('campus_maps_url', config('campus.google_maps_url')),
                'zoho_preferred_campus' => $g('zoho_preferred_campus', config('zoho.preferred_campus')),
                'seo_city' => $g('seo_city', $this->activeCampus()?->city ?? 'Vellore'),
                'seo_state' => $g('seo_state', $this->activeCampus()?->state ?? 'Tamil Nadu'),
                'seo_title' => $g('seo_title', config('campus.name') . ' | Best CBSE School'),
                'seo_description' => $g('seo_description', config('campus.affiliation')),
                'seo_keywords' => $g('seo_keywords', config('campus.name')),
                'ticker_1' => $g('ticker_1', 'Admissions Open 2027–28 — Book a Campus Visit'),
                'ticker_2' => $g('ticker_2', 'Celebrating Board & Competitive Exam Achievers (IIT-JEE, NEET & Olympiads)'),
                'ticker_3' => $g('ticker_3', 'Explore Campus Life: 78 Classrooms, 6 Laboratories & Smart Classrooms'),
                'hero_eyebrow' => $g('hero_eyebrow', 'CBSE Affiliated · Residential & Co-Educational · Vellore'),
                'hero_title' => $g('hero_title', 'Where Wisdom'),
                'hero_title_italic' => $g('hero_title_italic', 'Meets Ambition.'),
                'hero_subtitle' => $g('hero_subtitle', config('campus.name') . ' blends rigorous CBSE academics with integrated IIT-JEE, NEET & Olympiad foundation from Grade VI+, nurturing confident, compassionate global leaders.'),
                'stat_1_value' => $g('stat_1_value', '78'),
                'stat_1_label' => $g('stat_1_label', 'Classrooms'),
                'stat_2_value' => $g('stat_2_value', '6'),
                'stat_2_label' => $g('stat_2_label', 'Laboratories'),
                'stat_3_value' => $g('stat_3_value', '850+'),
                'stat_3_label' => $g('stat_3_label', 'Students'),
                'stat_4_value' => $g('stat_4_value', '40 yrs'),
                'stat_4_label' => $g('stat_4_label', 'Of Excellence'),
                'video_1_id' => $g('video_1_id', 'CFyqVwEOxjA'),
                'video_1_badge' => $g('video_1_badge', 'Parent & Student Story'),
                'video_1_title' => $g('video_1_title', "From Velammal to IIT Kharagpur | Rithikesh's Journey"),
                'video_2_id' => $g('video_2_id', 'oB8UB0WguN0'),
                'video_2_badge' => $g('video_2_badge', 'JEE Success Story'),
                'video_2_title' => $g('video_2_title', "From 9th Grade to IIT Madras | Lakshana's Journey"),
                'video_3_id' => $g('video_3_id', 'HZWkZtQ0qjg'),
                'video_3_badge' => $g('video_3_badge', 'NEET Success Story'),
                'video_3_title' => $g('video_3_title', "From Nagapattinam to NEET Rank 550 | Nilavarasi's Journey"),
                'cta_banner_heading' => $g('cta_banner_heading', 'Admissions are now open for'),
                'cta_banner_year' => $g('cta_banner_year', '2027 – 28.'),
                'cta_banner_subtext' => $g('cta_banner_subtext', 'Pre-KG to Grade XII · CBSE · Residential & Day-Scholar Options'),
            ],
        ]);
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['required', 'image', 'max:6144'],
        ]);

        $dir = public_path('uploads/banners');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('photo');
        $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        CampusBanner::create([
            'campus_id' => $this->activeCampusId(),
            'title' => $validated['title'] ?? 'Campus Banner',
            'image_path' => 'uploads/banners/' . $filename,
            'link_url' => $validated['link_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('status', 'Home page banner uploaded.');
    }

    public function destroyBanner(CampusBanner $campusBanner): RedirectResponse
    {
        if ((int) $campusBanner->campus_id !== (int) $this->activeCampusId()) {
            abort(403);
        }
        $campusBanner->delete();

        return back()->with('status', 'Banner removed.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $campusId = $this->activeCampusId();

        $keys = [
            'campus_name', 'campus_short_name', 'campus_whatsapp', 'campus_maps_url', 'zoho_preferred_campus',
            'seo_city', 'seo_state', 'seo_title', 'seo_description', 'seo_keywords',
            'ticker_1', 'ticker_2', 'ticker_3',
            'hero_eyebrow', 'hero_title', 'hero_title_italic', 'hero_subtitle',
            'stat_1_value', 'stat_1_label', 'stat_2_value', 'stat_2_label',
            'stat_3_value', 'stat_3_label', 'stat_4_value', 'stat_4_label',
            'video_1_id', 'video_1_badge', 'video_1_title',
            'video_2_id', 'video_2_badge', 'video_2_title',
            'video_3_id', 'video_3_badge', 'video_3_title',
            'cta_banner_heading', 'cta_banner_year', 'cta_banner_subtext',
        ];

        $validated = $request->validate([
            'logo' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('logo')) {
            $dir = public_path('uploads/logos');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('logo');
            $filename = 'logo-' . $campusId . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            SiteSetting::setValue('campus_logo', 'uploads/logos/' . $filename, $campusId);
        }

        foreach ($keys as $key) {
            if ($request->has($key)) {
                $val = (string) $request->input($key, '');
                if (str_ends_with($key, '_id') && str_contains($val, 'youtube.com')) {
                    parse_str((string) parse_url($val, PHP_URL_QUERY), $q);
                    $val = $q['v'] ?? $val;
                } elseif (str_ends_with($key, '_id') && str_contains($val, 'youtu.be/')) {
                    $val = trim((string) parse_url($val, PHP_URL_PATH), '/');
                }
                SiteSetting::setValue($key, $val, $campusId);
            }
        }

        AdminActivityLog::record('Updated Home & SEO', 'Updated Home Page, Branding & SEO settings', $campusId, $request);

        return back()->with('status', 'Home page & campus branding updated.');
    }
}
