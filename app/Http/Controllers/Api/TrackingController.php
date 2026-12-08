<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Models\EnquiryLog;
use App\Services\GeoLocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function storeEnquiry(Request $request): JsonResponse
    {
        $data = $request->validate([
            'page_path' => ['nullable', 'string', 'max:255'],
            'lead_source' => ['nullable', 'string', 'max:100'],
            'grade' => ['nullable', 'string', 'max:20'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:150'],
            'campus_slug' => ['nullable', 'string', 'max:100'],
        ]);

        $campusId = Campus::where('slug', $data['campus_slug'] ?? 'vellore')->value('id');
        $geo = GeoLocationService::resolve($request);

        EnquiryLog::create([
            'campus_id' => $campusId,
            'page_path' => $data['page_path'] ?? '/',
            'lead_source' => $data['lead_source'] ?? 'Website',
            'grade' => $data['grade'] ?? null,
            'utm_source' => $data['utm_source'] ?? null,
            'utm_campaign' => $data['utm_campaign'] ?? null,
            'city' => $geo['city'],
            'country' => $geo['country'],
        ]);

        return response()->json(['status' => 'ok'], 201);
    }
}
