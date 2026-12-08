<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AchievementApiController extends Controller
{
    public function index(): JsonResponse
    {
        $achievements = Achievement::published()->paginate(15);

        return response()->json($achievements);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'student_grade' => ['nullable', 'string', 'max:50'],
            'summary' => ['required', 'string'],
            'body' => ['required', 'string'],
            'featured_image_url' => ['nullable', 'url', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $achievement = Achievement::updateOrCreate(
            ['slug' => $validated['slug']],
            [
                'title' => $validated['title'],
                'category' => $validated['category'] ?? 'Academics',
                'student_grade' => $validated['student_grade'] ?? null,
                'summary' => $validated['summary'],
                'body' => $validated['body'],
                'featured_image_url' => $validated['featured_image_url'] ?? null,
                'is_published' => $validated['is_published'] ?? true,
                'published_at' => $validated['published_at'] ?? now(),
            ]
        );

        return response()->json($achievement, 201);
    }
}
