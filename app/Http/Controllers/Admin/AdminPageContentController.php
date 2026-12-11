<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPageContentController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        $campusId = $this->activeCampusId();
        $g = fn (string $key, ?string $default = '') => SiteSetting::getValue($key, $default, $campusId);

        return view('admin.pages-editor', [
            'campus' => $this->activeCampus(),
            'pages' => [
                'about_title' => $g('about_title', 'Enlightenment Through Education'),
                'about_intro' => $g('about_intro', config('campus.name') . ' carries forward the Velammal Educational Trust legacy of nearly four decades, uniting CBSE academic rigor with residential and day-scholar character formation.'),
                'about_philosophy' => $g('about_philosophy', "Founded in 1986, Velammal has grown into one of South India's most respected educational institutions. Our Bodhi Campus provides a calm, structured sanctuary where students master foundational concepts and build lifelong discipline."),
                'academics_title' => $g('academics_title', 'A Curriculum Built on Rigor & Wonder'),
                'academics_intro' => $g('academics_intro', 'CBSE curriculum enhanced by our Daily Review and Test System (DRTS), VISTO competency assessments, and integrated competitive foundation.'),
                'skills_title' => $g('skills_title', 'Skill Development'),
                'skills_intro' => $g('skills_intro', 'Creative, confident and prepared for the future — learning that goes far beyond academics.'),
                'admissions_title' => $g('admissions_title', 'A Place Where Potential Meets Purpose'),
                'admissions_intro' => $g('admissions_intro', 'Applications are open for Pre-KG through Grade XII.'),
                'contact_hours' => $g('contact_hours', 'Monday – Saturday, 8:30 AM – 4:30 PM'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $campusId = $this->activeCampusId();
        $keys = [
            'about_title', 'about_intro', 'about_philosophy',
            'academics_title', 'academics_intro',
            'skills_title', 'skills_intro',
            'admissions_title', 'admissions_intro',
            'contact_hours',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), $campusId);
            }
        }

        AdminActivityLog::record('Updated Page Content', 'Updated subpage content', $campusId, $request);

        return back()->with('status', 'Page content updated for your campus.');
    }
}
