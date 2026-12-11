<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFooterController extends Controller
{
    use ResolvesAdminCampus;

    public function edit(): View
    {
        $campusId = $this->activeCampusId();

        return view('admin.footer', [
            'footer_mission' => SiteSetting::getValue('footer_mission', '', $campusId),
            'footer_address' => SiteSetting::getValue('footer_address', config('campus.address'), $campusId),
            'footer_phones' => SiteSetting::getValue('footer_phones', implode(' / ', config('campus.phones')), $campusId),
            'footer_email' => SiteSetting::getValue('footer_email', config('campus.email'), $campusId),
            'footer_facebook' => SiteSetting::getValue('footer_facebook', config('campus.social.facebook'), $campusId),
            'footer_instagram' => SiteSetting::getValue('footer_instagram', config('campus.social.instagram'), $campusId),
            'footer_youtube' => SiteSetting::getValue('footer_youtube', config('campus.social.youtube'), $campusId),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'footer_mission' => ['required', 'string', 'max:1000'],
            'footer_address' => ['required', 'string', 'max:500'],
            'footer_phones' => ['required', 'string', 'max:255'],
            'footer_email' => ['required', 'email', 'max:255'],
            'footer_facebook' => ['nullable', 'url', 'max:500'],
            'footer_instagram' => ['nullable', 'url', 'max:500'],
            'footer_youtube' => ['nullable', 'url', 'max:500'],
        ]);

        $campusId = $this->activeCampusId();
        foreach ($validated as $key => $value) {
            SiteSetting::setValue($key, $value, $campusId);
        }

        AdminActivityLog::record('Updated Footer', 'Updated footer contact & mission', $campusId, $request);

        return back()->with('status', 'Footer content updated.');
    }
}
