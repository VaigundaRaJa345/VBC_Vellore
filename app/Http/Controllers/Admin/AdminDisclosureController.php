<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResolvesAdminCampus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\DisclosureItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminDisclosureController extends Controller
{
    use ResolvesAdminCampus;

    public function index(): View
    {
        $sections = DisclosureItem::where('campus_id', $this->activeCampusId())
            ->orderBy('section')
            ->orderBy('sr_no')
            ->get()
            ->groupBy('section');

        return view('admin.disclosure', [
            'sections' => $sections,
        ]);
    }

    public function update(Request $request, DisclosureItem $disclosureItem): RedirectResponse
    {
        $validated = $request->validate([
            'details' => ['nullable', 'string', 'max:1000'],
            'extra' => ['nullable', 'string', 'max:1000'],
            'col3' => ['nullable', 'string', 'max:255'],
            'col4' => ['nullable', 'string', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        if ($request->hasFile('document')) {
            $dir = public_path('uploads/disclosure');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('document');
            $filename = 'sec-' . strtolower($disclosureItem->section) . '-' . $disclosureItem->sr_no . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $disclosureItem->document_path = 'uploads/disclosure/' . $filename;
        }

        foreach (['details', 'extra', 'col3', 'col4'] as $field) {
            if (array_key_exists($field, $validated)) {
                $disclosureItem->{$field} = $validated[$field];
            }
        }

        $disclosureItem->save();

        AdminActivityLog::record('Updated Disclosure', 'Section ' . $disclosureItem->section . ' #' . $disclosureItem->sr_no, $disclosureItem->campus_id, $request);

        return back()->with('status', 'Disclosure item updated.');
    }

    public function removeDocument(DisclosureItem $disclosureItem): RedirectResponse
    {
        $disclosureItem->document_path = null;
        $disclosureItem->save();

        return back()->with('status', 'Document removed.');
    }
}
