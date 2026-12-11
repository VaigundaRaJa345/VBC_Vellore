<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VbcVelloreTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_routes_return_200_and_render_campus_name(): void
    {
        $routes = [
            '/',
            '/about',
            '/academics',
            '/skill-development',
            '/gallery',
            '/achievements',
            '/admissions',
            '/enquire',
            '/disclosure',
            '/contact',
            '/privacy-policy',
            '/terms-and-conditions',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('Velammal Bodhi Campus – Vellore', false);
        }

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml');

        $this->get('/this-page-does-not-exist-404')
            ->assertStatus(404)
            ->assertSee('Page Not')
            ->assertSee('Back to Home');
    }

    public function test_zoho_webform_renders_hidden_preferred_campus_input(): void
    {
        $response = $this->get('/enquire');

        $response->assertStatus(200);
        $response->assertSee('name="LEADCF7"', false);
        $response->assertSee('value="VBC - Vellore"', false);
        $response->assertSee('name="LEADCF10"', false);
        $response->assertSee('vbcvellore.com', false);
    }

    public function test_achievements_hub_api_requires_valid_token_and_publishes_to_frontend(): void
    {
        $payload = [
            'title' => 'Vellore Scholar Wins State Olympiad Gold',
            'slug' => 'vellore-scholar-wins-state-olympiad-gold',
            'category' => 'Olympiads',
            'student_grade' => 'Grade X',
            'summary' => 'Aarav K. secured 1st place in the State Mathematics Olympiad.',
            'body' => 'Full story of the achievement at Velammal Bodhi Campus – Vellore.',
            'is_published' => true,
        ];

        $this->postJson('/api/v1/achievements', $payload)
            ->assertStatus(401);

        $this->withHeader('X-Hub-Token', config('zoho.hub_api_token'))
            ->postJson('/api/v1/achievements', $payload)
            ->assertStatus(201)
            ->assertJsonFragment(['slug' => 'vellore-scholar-wins-state-olympiad-gold']);

        $this->get('/achievements')
            ->assertStatus(200)
            ->assertSee('Vellore Scholar Wins State Olympiad Gold');
    }
}
