<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Campus;
use App\Models\EventPopup;
use App\Models\SiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_requires_authentication_and_accepts_configured_credentials(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => 'vbcvellore@gmail.com',
            'password' => 'Vbcvellore@123',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertStatus(200)->assertSee('Campus Dashboard');
        $this->get('/admin/super')->assertStatus(403);
    }

    public function test_super_admin_can_login_switch_campuses_and_add_new_campus(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ])->assertRedirect('/admin/super');

        $this->get('/admin/super')
            ->assertStatus(200)
            ->assertSee('Super Admin Dashboard')
            ->assertSee('Velammal Bodhi Campus - Vellore')
            ->assertSee('Velammal Vision Campus - Ponneri');

        $ponneri = Campus::where('slug', 'ponneri-vision')->firstOrFail();

        $this->post('/admin/super/switch-campus', [
            'campus_id' => $ponneri->id,
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Velammal Vision Campus - Ponneri');

        $this->post('/admin/super/campuses', [
            'name' => 'Velammal Bodhi Campus – Madurai',
            'slug' => 'madurai',
            'domain' => 'https://vbcmadurai.com',
            'preferred_campus_value' => 'VBC - Madurai',
        ])->assertRedirect();

        $this->assertDatabaseHas('campuses', ['slug' => 'madurai']);
    }

    public function test_disclosure_page_renders_all_seven_cbse_sections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/disclosures');
        $response->assertStatus(200);
        $response->assertSee('GENERAL INFORMATION:');
        $response->assertSee('DOCUMENTS AND INFORMATION:');
        $response->assertSee('RESULT AND ACADEMICS');
        $response->assertSee('RESULT CLASS: X');
        $response->assertSee('RESULT CLASS: XII');
        $response->assertSee('STAFF (TEACHING):');
        $response->assertSee('SCHOOL INFRASTRUCTURE:');
    }

    public function test_admin_can_manage_footer_and_single_active_event_popup(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/admin/login', [
            'email' => 'vbcvellore@gmail.com',
            'password' => 'Vbcvellore@123',
        ]);

        // Footer update
        $this->post('/admin/footer', [
            'footer_mission' => 'Updated Vellore Campus Mission',
            'footer_address' => 'Vellore Campus Address',
            'footer_phones' => '+91 81243 51111',
            'footer_email' => 'vellore@velammalbodhicampus.com',
        ])->assertRedirect();

        $this->assertSame('Updated Vellore Campus Mission', SiteSetting::getValue('footer_mission'));
        $this->get('/')->assertSee('Updated Vellore Campus Mission');

        // Event pop-ups: only one active at a time
        $this->post('/admin/popups', [
            'title' => 'First Event',
            'photo' => UploadedFile::fake()->image('event1.jpg'),
            'is_active' => '1',
        ])->assertRedirect();

        $this->post('/admin/popups', [
            'title' => 'Second Event',
            'photo' => UploadedFile::fake()->image('event2.jpg'),
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertSame(1, EventPopup::where('is_active', true)->count());
        $this->assertTrue(EventPopup::where('title', 'Second Event')->first()->is_active);
    }

    public function test_analytics_tracks_visits_live_users_locations_and_enquiries(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->withHeaders(['CF-IPCountry' => 'IN', 'CF-IPCity' => 'Vellore'])
            ->get('/')
            ->assertStatus(200);

        $this->withHeaders(['CF-IPCountry' => 'IN', 'CF-IPCity' => 'Vellore'])
            ->postJson('/api/v1/track/enquiry', [
                'campus_slug' => 'vellore',
                'page_path' => '/enquire',
                'lead_source' => 'Website',
                'grade' => 'VI',
            ])->assertStatus(201);

        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        $this->get('/admin/super')
            ->assertStatus(200)
            ->assertSee('Network Live Users')
            ->assertSee('Vellore, IN');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Live Users (5m)')
            ->assertSee('Enquiries Received')
            ->assertSee('Vellore, IN');
    }

    public function test_campus_admin_can_customize_home_banners_hero_stats_and_pages_without_coding(): void
    {
        $this->seed(DatabaseSeeder::class);

        $vellore = Campus::where('slug', 'vellore')->firstOrFail();

        // Super Admin creates a dedicated Campus Admin account for Vellore
        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        $this->post('/admin/super/admins', [
            'name' => 'Vellore Web Admin',
            'email' => 'webadmin.vellore@velammal.com',
            'password' => 'Vellore@2026',
            'campus_id' => $vellore->id,
        ])->assertRedirect();

        $this->post('/admin/logout');

        // Campus Admin logs in
        $this->post('/admin/login', [
            'email' => 'webadmin.vellore@velammal.com',
            'password' => 'Vellore@2026',
        ])->assertRedirect('/admin');

        // Upload Home Banner
        $this->post('/admin/home-builder/banners', [
            'title' => 'New Campus Banner 2027',
            'photo' => UploadedFile::fake()->image('banner1.jpg'),
        ])->assertRedirect();

        // Update Home Hero & Stats
        $this->post('/admin/home-builder/settings', [
            'hero_title' => 'Empowering Future',
            'hero_title_italic' => 'Innovators.',
            'stat_1_value' => '95',
            'stat_1_label' => 'Smart Classrooms',
            'video_1_id' => 'https://www.youtube.com/watch?v=CFyqVwEOxjA',
        ])->assertRedirect();

        // Update About Page content
        $this->post('/admin/pages', [
            'about_title' => 'Vellore Legacy of Excellence',
        ])->assertRedirect();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('New Campus Banner 2027')
            ->assertSee('Empowering Future')
            ->assertSee('Innovators.')
            ->assertSee('Smart Classrooms');

        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('Vellore Legacy of Excellence');
    }

    public function test_super_admin_can_launch_new_campus_website_with_separate_domain_routing(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        // Launch a brand new campus site with its own domain & admin login (OFF by default)
        $this->post('/admin/super/campuses', [
            'name' => 'Velammal Bodhi Campus – Madurai',
            'slug' => 'madurai',
            'city' => 'Madurai',
            'state' => 'Tamil Nadu',
            'domain' => 'vbcmadurai.com',
            'preferred_campus_value' => 'VBC - Madurai',
            'address' => 'Madurai Ring Road, Madurai – 625 001',
            'phone' => '+91 98765 43210',
            'email' => 'madurai@velammalbodhicampus.com',
            'admin_name' => 'Madurai Web Admin',
            'admin_email' => 'admin@vbcmadurai.com',
            'admin_password' => 'Madurai@2026',
        ])->assertRedirect('/admin');

        $madurai = Campus::where('slug', 'madurai')->firstOrFail();
        $this->assertFalse($madurai->is_active);

        // Log out so public visitor check enforces OFF state (503)
        $this->post('/admin/logout');
        $this->get('https://vbcmadurai.com/')->assertStatus(503);

        // Super Admin logs back in, checks credentials + activity logs, and turns Madurai ON
        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        $this->get('/admin/super')
            ->assertStatus(200)
            ->assertSee('admin@vbcmadurai.com')
            ->assertSee('Madurai@2026')
            ->assertSee('Created Campus');

        $this->post('/admin/super/campuses/' . $madurai->id . '/toggle')->assertRedirect();
        $this->post('/admin/logout');

        // Verify Madurai's domain now serves Madurai's cloned site, location SEO & disclosures
        $this->get('https://vbcmadurai.com/')
            ->assertStatus(200)
            ->assertSee('Velammal Bodhi Campus – Madurai')
            ->assertSee('Best CBSE School in Madurai, Tamil Nadu')
            ->assertSee('Madurai Ring Road, Madurai – 625 001');

        $this->get('https://vbcmadurai.com/disclosures')
            ->assertStatus(200)
            ->assertSee('VELAMMAL BODHI CAMPUS – MADURAI')
            ->assertSee('madurai@velammalbodhicampus.com');

        // Verify Vellore's domain still serves Vellore's site
        $this->get('https://vbcvellore.com/')
            ->assertStatus(200)
            ->assertSee('Best CBSE School in Vellore, Tamil Nadu');
    }

    public function test_weekly_blog_monday_reminders_and_super_admin_custom_messages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $vellore = Campus::where('slug', 'vellore')->firstOrFail();

        // 1. Monday reminder runs for active Vellore campus (no blog this week yet)
        $this->artisan('blog:send-monday-reminders')
            ->assertExitCode(0);

        // 2. Super Admin sends a custom message to Vellore campus admin
        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        $this->post('/admin/super/messages', [
            'campus_id' => $vellore->id,
            'subject' => 'Upload Annual Day Photos',
            'message' => 'Please upload 5 photos from Annual Day before Friday.',
        ])->assertRedirect();

        $this->post('/admin/logout');

        // 3. Vellore Campus Admin logs in, sees both notifications, marks read, and publishes weekly blog
        $this->post('/admin/login', [
            'email' => 'vbcvellore@gmail.com',
            'password' => 'Vbcvellore@123',
        ]);

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Weekly Blog Reminder (Monday)')
            ->assertSee('Upload Annual Day Photos');

        $this->post('/admin/blog', [
            'title' => 'Science Expo Highlights at Vellore',
            'category' => 'Campus Life',
            'summary' => 'Students showcased 40+ working STEM models.',
            'body' => 'Full weekly blog article body for Velammal Bodhi Campus Vellore.',
            'video_url' => 'https://www.youtube.com/watch?v=CFyqVwEOxjA',
            'instagram_url' => 'https://www.instagram.com/velammal_bodhi_vellore/',
            'facebook_url' => 'https://www.facebook.com/VelammalBodhiCampusPonneri/',
            'article_label' => 'Read Press Release',
            'article_url' => 'https://vbcvellore.com',
        ])->assertRedirect();

        // Blog is pending approval — NOT visible publicly yet
        $this->get('/blog')
            ->assertStatus(200)
            ->assertDontSee('Science Expo Highlights at Vellore');

        $post = BlogPost::where('title', 'Science Expo Highlights at Vellore')->firstOrFail();
        $this->assertSame('pending', $post->status);

        $this->post('/admin/logout');

        // 4. Super Admin rejects with reason -> Campus Admin gets notified in Notification Bell
        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        $this->post('/admin/super/blogs/' . $post->id . '/reject', [
            'rejection_reason' => 'Please add student winner names before publishing.',
        ])->assertRedirect();

        $this->post('/admin/logout');

        $this->post('/admin/login', [
            'email' => 'vbcvellore@gmail.com',
            'password' => 'Vbcvellore@123',
        ]);

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Blog Rejected: Science Expo Highlights at Vellore')
            ->assertSee('Please add student winner names before publishing.');

        $this->post('/admin/logout');

        // 5. Super Admin edits & approves -> Now live on /blog and /blog/{slug} with links
        $this->post('/admin/login', [
            'email' => 'superadmin@velammal.com',
            'password' => 'SuperAdmin@2026',
        ]);

        $this->post('/admin/super/blogs/' . $post->id . '/update', [
            'title' => 'Science Expo Highlights at Vellore (Edited)',
            'category' => 'Campus Life',
            'summary' => 'Students showcased 40+ working STEM models.',
            'body' => 'Updated article body with winner names.',
            'approve_now' => '1',
        ])->assertRedirect();

        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('Science Expo Highlights at Vellore (Edited)');

        $this->get('/blog/' . $post->slug)
            ->assertStatus(200)
            ->assertSee('Updated article body with winner names.')
            ->assertSee('Instagram')
            ->assertSee('Facebook')
            ->assertSee('Read Press Release');

        // 6. Footer newsletter subscribe saves subscriber locally
        $this->postJson('/subscribe', ['email' => 'parent@example.com'])
            ->assertStatus(201)
            ->assertJsonFragment(['message' => 'Subscribed ✓']);

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'parent@example.com']);
    }
}
