<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Services\CampusContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $campus = CampusContext::current();
        $campusId = $campus?->id;
        $sourceSite = $request->getHost();

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['campus_id' => $campusId, 'email' => strtolower($validated['email'])],
            ['source_site' => $sourceSite]
        );

        $synced = false;
        $xnQsjsdp = config('zoho.xnQsjsdp');
        $xmIwtLD = config('zoho.xmIwtLD');

        if ($xnQsjsdp && $xmIwtLD && ! app()->runningUnitTests()) {
            try {
                $preferredCampus = SiteSetting::getValue('zoho_preferred_campus', $campus?->preferred_campus_value ?? config('zoho.preferred_campus'), $campusId);
                $resp = Http::asForm()->timeout(4)->post(config('zoho.webform_action_url'), [
                    'xnQsjsdp' => $xnQsjsdp,
                    'xmIwtLD' => $xmIwtLD,
                    'actionType' => config('zoho.action_type'),
                    'returnURL' => url('/'),
                    'Last Name' => 'Newsletter Subscriber',
                    'Mobile' => '0000000000',
                    'Email' => $subscriber->email,
                    'LEADCF7' => $preferredCampus,
                    'Lead Source' => 'Website',
                    'LEADCF10' => 'Newsletter | ' . $sourceSite,
                ]);
                $synced = $resp->successful() || $resp->redirect();
                if ($synced) {
                    $subscriber->update(['synced_to_zoho' => true]);
                }
            } catch (\Throwable $e) {
                // Keep local subscription even if Zoho endpoint times out
            }
        }

        return response()->json([
            'message' => 'Subscribed ✓',
            'synced_to_zoho' => $synced,
        ], 201);
    }
}
