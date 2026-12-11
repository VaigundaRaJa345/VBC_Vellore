<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\EventPopup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPopupController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        return view('admin.popups', [
            'popups' => EventPopup::where('campus_id', $this->activeCampusId())->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'photo' => ['required', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $dir = public_path('uploads/popups');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('photo');
        $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $campusId = $this->activeCampusId();
        $activate = $request->boolean('is_active');
        if ($activate) {
            EventPopup::where('campus_id', $campusId)->update(['is_active' => false]);
        }

        EventPopup::create([
            'campus_id' => $campusId,
            'title' => $validated['title'],
            'image_path' => 'uploads/popups/' . $filename,
            'link_url' => $validated['link_url'] ?? null,
            'is_active' => $activate,
        ]);

        AdminActivityLog::record('Uploaded Event Pop-up', $validated['title'], $campusId, $request);

        return back()->with('status', 'Event pop-up saved.' . ($activate ? ' Activated as the single live pop-up.' : ''));
    }

    public function activate(EventPopup $eventPopup): RedirectResponse
    {
        EventPopup::where('campus_id', $eventPopup->campus_id)->update(['is_active' => false]);
        $eventPopup->update(['is_active' => true]);

        return back()->with('status', 'Pop-up activated. All other pop-ups have been deactivated.');
    }

    public function deactivate(EventPopup $eventPopup): RedirectResponse
    {
        $eventPopup->update(['is_active' => false]);

        return back()->with('status', 'Pop-up deactivated.');
    }

    public function destroy(EventPopup $eventPopup): RedirectResponse
    {
        $eventPopup->delete();

        return back()->with('status', 'Pop-up deleted.');
    }
}
