<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Campus;
use Illuminate\Support\Facades\Auth;

trait ResolvesAdminCampus
{
    protected function activeCampus(): ?Campus
    {
        $user = Auth::user();
        if (! $user) {
            return null;
        }

        if ($user->isSuperAdmin()) {
            $campusId = session('admin_campus_id');
            if ($campusId) {
                $found = Campus::find($campusId);
                if ($found) {
                    return $found;
                }
            }

            return Campus::where('slug', 'vellore')->first() ?? Campus::first();
        }

        return $user->campus ?? Campus::where('slug', 'vellore')->first();
    }

    protected function activeCampusId(): ?int
    {
        return $this->activeCampus()?->id;
    }
}
