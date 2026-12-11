<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\BlogPost;
use App\Models\Campus;
use App\Models\CampusBanner;
use App\Models\DisclosureItem;
use App\Models\EventPopup;
use App\Models\GalleryItem;
use App\Models\SiteSetting;
use App\Services\CampusContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    private function currentCampusId(): ?int
    {
        return CampusContext::currentId();
    }

    public function home(): View
    {
        $campusId = $this->currentCampusId();
        $achievements = Achievement::published()
            ->when($campusId, fn ($q) => $q->where(fn ($sub) => $sub->where('campus_id', $campusId)->orWhereNull('campus_id')))
            ->take(3)
            ->get();
        $activePopup = EventPopup::where('is_active', true)
            ->when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->first();
        $banners = CampusBanner::where('is_active', true)
            ->when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.home', [
            'achievements' => $achievements,
            'activePopup' => $activePopup,
            'banners' => $banners,
            'campusId' => $campusId,
            'metaTitle' => SiteSetting::getValue('seo_title', SiteSetting::getValue('campus_name', config('campus.name'), $campusId) . ' | Where Wisdom Meets Ambition', $campusId),
            'metaDescription' => SiteSetting::getValue('seo_description', 'CBSE Affiliated residential & co-educational school with integrated IIT-JEE, NEET & Olympiad foundation. Admissions open for 2027–28.', $campusId),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'metaTitle' => 'About Us | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Discover the Velammal legacy since 1986 and our educational philosophy — Enlightenment Through Education — at Velammal Bodhi Campus – Vellore.',
        ]);
    }

    public function academics(): View
    {
        return view('pages.academics', [
            'metaTitle' => 'Academics & Competitive Foundation | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'CBSE curriculum with DRTS, VISTO, Olympiad & IIT-JEE / NEET Foundation Programme (Grade VI–XII) at Velammal Bodhi Campus – Vellore.',
        ]);
    }

    public function skillDevelopment(): View
    {
        return view('pages.skill-development', [
            'metaTitle' => 'Skill Development, Clubs & Sports | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Robotics, Astronomy, STEM, Entrepreneurship, Martial Arts, Music, Design, and Sports Excellence at Velammal Bodhi Campus – Vellore.',
        ]);
    }

    public function gallery(Request $request): View
    {
        $campusId = $this->currentCampusId();
        $category = $request->query('category');
        $query = GalleryItem::when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->orderByDesc('id');
        if ($category && in_array($category, ['Campus', 'Labs', 'Sports', 'Events', 'Classrooms'], true)) {
            $query->where('category', $category);
        }

        return view('pages.gallery', [
            'items' => $query->get(),
            'activeCategory' => $category,
            'metaTitle' => 'Campus Gallery | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Explore classrooms, laboratories, smart classes, sports grounds, and student life at Velammal Bodhi Campus – Vellore.',
        ]);
    }

    public function achievements(Request $request): View
    {
        $category = $request->query('category');

        $query = Achievement::published();
        if ($category && in_array($category, ['Academics', 'Sports', 'Olympiads', 'Cultural'], true)) {
            $query->where('category', $category);
        }

        $achievements = $query->paginate(9)->withQueryString();

        return view('pages.achievements', [
            'achievements' => $achievements,
            'activeCategory' => $category,
            'metaTitle' => 'Student Achievements & Campus News | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Celebrating board toppers, Olympiad medalists, NEET/JEE qualifiers, and sports champions at Velammal Bodhi Campus – Vellore.',
        ]);
    }

    public function achievementShow(string $slug): View
    {
        $achievement = Achievement::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('pages.achievement-show', [
            'achievement' => $achievement,
            'metaTitle' => $achievement->title . ' | Velammal Bodhi Campus – Vellore',
            'metaDescription' => $achievement->summary,
        ]);
    }

    public function admissions(Request $request): View
    {
        return view('pages.admissions', [
            'submitted' => $request->boolean('submitted'),
            'metaTitle' => 'Admissions 2027–28 | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Apply for 2027–28 admissions at Velammal Bodhi Campus – Vellore. View our 4-step process, grade eligibility, and required documents.',
        ]);
    }

    public function enquire(): View
    {
        return view('pages.enquire', [
            'metaTitle' => 'Admissions Enquiry 2027–28 | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Enquire online for 2027–28 admissions at Velammal Bodhi Campus – Vellore (CBSE, Pre-KG to Grade XII).',
        ]);
    }

    public function disclosure(): View
    {
        $campusId = $this->currentCampusId();
        $sections = DisclosureItem::when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->orderBy('section')
            ->orderBy('sr_no')
            ->get()
            ->groupBy('section');

        return view('pages.disclosure', [
            'sections' => $sections,
            'metaTitle' => 'CBSE Mandatory Public Disclosure | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Mandatory Public Disclosure (Appendix IX) for Velammal Bodhi Campus – Vellore.',
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'metaTitle' => 'Contact Us | Velammal Bodhi Campus – Vellore',
            'metaDescription' => 'Reach Velammal Bodhi Campus – Vellore at Ezhil Nagar, Periya Allapuram, Thorapadi Post, Vellore – 632 002 or call +91 81243 51111.',
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            url('/'),
            url('/about'),
            url('/academics'),
            url('/skill-development'),
            url('/gallery'),
            url('/blog'),
            url('/achievements'),
            url('/admissions'),
            url('/enquire'),
            url('/disclosure'),
            url('/contact'),
            url('/privacy-policy'),
            url('/terms-and-conditions'),
        ];

        $achievements = Achievement::published()->pluck('slug');
        foreach ($achievements as $slug) {
            $urls[] = url('/achievements/' . $slug);
        }

        return response()
            ->view('pages.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    public function blog(Request $request): View
    {
        $campusId = $this->currentCampusId();
        $category = $request->query('category');
        $query = BlogPost::published()->when($campusId, fn ($q) => $q->where('campus_id', $campusId));

        if ($category && in_array($category, ['Campus Life', 'Academics', 'Parenting', 'Events', 'Achievements'], true)) {
            $query->where('category', $category);
        }

        return view('pages.blog', [
            'posts' => $query->paginate(9)->withQueryString(),
            'activeCategory' => $category,
            'metaTitle' => 'Weekly Blog | ' . SiteSetting::getValue('campus_name', config('campus.name'), $campusId),
            'metaDescription' => 'Weekly articles, academic insights, and campus stories from ' . SiteSetting::getValue('campus_name', config('campus.name'), $campusId),
        ]);
    }

    public function blogShow(string $slug): View
    {
        $campusId = $this->currentCampusId();
        $post = BlogPost::where('slug', $slug)
            ->when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->where('is_published', true)
            ->firstOrFail();

        return view('pages.blog-show', [
            'post' => $post,
            'metaTitle' => $post->title . ' | ' . SiteSetting::getValue('campus_name', config('campus.name'), $campusId),
            'metaDescription' => $post->summary,
        ]);
    }

    public function privacyPolicy(): View
    {
        $campusId = $this->currentCampusId();
        $campusName = SiteSetting::getValue('campus_name', config('campus.name'), $campusId);

        return view('pages.privacy-policy', [
            'metaTitle' => 'Privacy Policy | ' . $campusName,
            'metaDescription' => 'Privacy Policy and data protection practices for ' . $campusName . '.',
        ]);
    }

    public function terms(): View
    {
        $campusId = $this->currentCampusId();
        $campusName = SiteSetting::getValue('campus_name', config('campus.name'), $campusId);

        return view('pages.terms-and-conditions', [
            'metaTitle' => 'Terms & Conditions | ' . $campusName,
            'metaDescription' => 'Terms and Conditions for using the ' . $campusName . ' website and admissions portal.',
        ]);
    }
}
