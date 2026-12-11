<?php

namespace App\Services;

use App\Models\Campus;
use App\Models\DisclosureItem;
use App\Models\SiteSetting;

class CampusProvisioner
{
    /**
     * Clone all default site settings and 7-section CBSE disclosure template for a new campus.
     */
    public static function provision(Campus $campus, array $details = []): void
    {
        $campusName = $campus->name;
        $city = $campus->city ?: ucfirst($campus->slug);
        $state = $campus->state ?: 'Tamil Nadu';
        $shortName = $details['short_name'] ?? ('VBC ' . ucfirst($campus->slug));
        $address = $details['address'] ?? ($city . ', ' . $state);
        $phone = $details['phone'] ?? '+91 96771 47777';
        $email = $details['email'] ?? ($campus->slug . '@velammalbodhicampus.com');
        $whatsapp = preg_replace('/\D+/', '', $phone) ?: config('campus.whatsapp');

        $settings = [
            'campus_name' => $campusName,
            'campus_short_name' => $shortName,
            'campus_logo' => 'images/vbc-logo.png',
            'campus_whatsapp' => $whatsapp,
            'campus_maps_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($campusName),
            'zoho_preferred_campus' => $campus->preferred_campus_value ?: $campusName,
            'seo_city' => $city,
            'seo_state' => $state,
            'seo_title' => $campusName . ' | Best CBSE School in ' . $city . ', ' . $state,
            'seo_description' => $campusName . ' in ' . $city . ', ' . $state . ' — CBSE Affiliated school with integrated IIT-JEE, NEET & Olympiad foundation. Admissions open.',
            'seo_keywords' => $campusName . ', CBSE school in ' . $city . ', best school in ' . $city . ', Velammal Bodhi Campus ' . $city . ', IIT JEE NEET school ' . $city,
            'ticker_1' => 'Admissions Open 2027–28 — Book a Campus Visit at ' . $shortName,
            'ticker_2' => 'Celebrating Board & Competitive Exam Achievers (IIT-JEE, NEET & Olympiads)',
            'ticker_3' => 'Explore Campus Life, Laboratories & Smart Classrooms at ' . $shortName,
            'hero_eyebrow' => 'CBSE Affiliated · Residential & Co-Educational · ' . ucfirst($campus->slug),
            'hero_title' => 'Where Wisdom',
            'hero_title_italic' => 'Meets Ambition.',
            'hero_subtitle' => $campusName . ' blends rigorous CBSE academics with integrated IIT-JEE, NEET & Olympiad foundation from Grade VI+, nurturing confident, compassionate global leaders.',
            'stat_1_value' => '50+',
            'stat_1_label' => 'Classrooms',
            'stat_2_value' => '6',
            'stat_2_label' => 'Laboratories',
            'stat_3_value' => '800+',
            'stat_3_label' => 'Students',
            'stat_4_value' => '40 yrs',
            'stat_4_label' => 'Of Excellence',
            'video_1_id' => 'CFyqVwEOxjA',
            'video_1_badge' => 'Parent & Student Story',
            'video_1_title' => "From Velammal to IIT Kharagpur | Rithikesh's Journey",
            'video_2_id' => 'oB8UB0WguN0',
            'video_2_badge' => 'JEE Success Story',
            'video_2_title' => "From 9th Grade to IIT Madras | Lakshana's Journey",
            'video_3_id' => 'HZWkZtQ0qjg',
            'video_3_badge' => 'NEET Success Story',
            'video_3_title' => "From Nagapattinam to NEET Rank 550 | Nilavarasi's Journey",
            'cta_banner_heading' => 'Admissions are now open for',
            'cta_banner_year' => '2027 – 28.',
            'cta_banner_subtext' => 'Pre-KG to Grade XII · CBSE · Residential & Day-Scholar Options',
            'about_title' => 'Enlightenment Through Education',
            'about_intro' => $campusName . ' carries forward the Velammal Educational Trust legacy of nearly four decades, uniting CBSE academic rigor with holistic character formation.',
            'about_philosophy' => "Founded in 1986, Velammal has grown into one of South India's most respected educational institutions. Our " . $shortName . ' campus provides a calm, structured sanctuary where students master foundational concepts and build lifelong discipline.',
            'academics_title' => 'A Curriculum Built on Rigor & Wonder',
            'academics_intro' => $campusName . ' delivers the CBSE curriculum enhanced by our Daily Review and Test System (DRTS), VISTO competency assessments, and integrated competitive foundation.',
            'skills_title' => 'Skill Development',
            'skills_intro' => 'Creative, confident and prepared for the future — learning that goes far beyond academics at ' . $campusName . '.',
            'admissions_title' => 'A Place Where Potential Meets Purpose',
            'admissions_intro' => 'Applications are open for Pre-KG through Grade XII at ' . $campusName . '.',
            'contact_hours' => 'Monday – Saturday, 8:30 AM – 4:30 PM',
            'footer_mission' => $campusName . ' blends rigorous CBSE academics with integrated IIT-JEE, NEET & Olympiad foundation and holistic character development.',
            'footer_address' => $address,
            'footer_phones' => $phone,
            'footer_email' => $email,
            'footer_facebook' => config('campus.social.facebook'),
            'footer_instagram' => config('campus.social.instagram'),
            'footer_youtube' => config('campus.social.youtube'),
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::firstOrCreate(
                ['campus_id' => $campus->id, 'key' => $key],
                ['value' => $value]
            );
        }

        if (DisclosureItem::where('campus_id', $campus->id)->exists()) {
            return;
        }

        $disclosures = [
            ['A', 1, '1', 'NAME OF THE SCHOOL', strtoupper($campusName), null, null, null],
            ['A', 2, '2', 'AFFILIATION NUMBER (IF APPLICABLE)', '—', null, null, null],
            ['A', 3, '3', 'SCHOOL CODE (IF APPLICABLE)', '—', null, null, null],
            ['A', 4, '4', 'COMPLETE ADDRESS WITH PIN CODE', strtoupper($address), null, null, null],
            ['A', 5, '5', 'PRINCIPAL NAME & QUALIFICATION', '—', null, null, null],
            ['A', 6, '6', 'SCHOOL MAIL ID', $email, null, null, null],

            ['B', 1, '1', 'COPIES OF AFFILIATION/UPGRADATION LETTER AND RECENT EXTENSION OF AFFILIATION IF ANY', null, null, null, null],
            ['B', 2, '2', 'COPIES OF SOCIETIES/TRUST/COMPANY REGISTRATION/RENEWAL CERTIFICATE, AS APPLICABLE', null, null, null, null],
            ['B', 3, '3', 'COPY OF NO OBJECTION CERTIFICATE (NOC) ISSUED, IF APPLICABLE BY THE STATE GOVT/UT', null, null, null, null],
            ['B', 4, '4', 'COPIES OF RECOGNITION CERTIFICATE UNDER RTE ACT 2009, AND ITS RENEWAL IF APPLICABLE', null, null, null, null],
            ['B', 5, '5', 'COPY OF VALID BUILDING SAFETY CERTIFICATE AS PER THE NATIONAL BUILDING CODE', null, null, null, null],
            ['B', 6, '6', 'COPY OF VALID FIRE SAFETY CERTIFICATE ISSUED BY THE COMPETENT AUTHORITY', null, null, null, null],
            ['B', 7, '7', 'COPY OF THE DEO CERTIFICATE SUBMITTED BY THE SCHOOL FOR AFFILIATION/UPGRADATION/EXTENSION OF AFFILIATION OR SELF CERTIFICATION BY SCHOOL', null, null, null, null],
            ['B', 8, '8', 'COPIES OF VALID WATER, HEALTH AND SANITATION CERTIFICATES', null, null, null, null],

            ['C', 1, '1', 'FEE STRUCTURE OF THE SCHOOL', null, null, null, null],
            ['C', 2, '2', 'ANNUAL ACADEMIC CALENDER', null, null, null, null],
            ['C', 3, '3', 'LIST OF SCHOOL MANAGEMENT COMMITTEE (SMC)', null, null, null, null],
            ['C', 4, '4', 'LIST OF PARENT TEACHER ASSOCIATION (PTA) MEMBERS', null, null, null, null],

            ['X', 1, '1', '2025-26', '—', '—', '—', '-'],
            ['XII', 1, '1', '2025-26', '—', '—', '—', '-'],

            ['D', 1, '1', 'PRINCIPAL', '1', '—', null, null],
            ['D', 2, '2', 'VICE PRINCIPAL', '—', '—', null, null],
            ['D', 3, '3', 'TOTAL NO. OF TEACHERS', '—', '—', null, null],
            ['D', 4, '4.1', 'PGT', '—', null, null, null],
            ['D', 5, '4.2', 'TGT', '—', null, null, null],
            ['D', 6, '4.3', 'PRT', '—', null, null, null],
            ['D', 7, '5', 'TEACHERS SECTION RATIO', '—', null, null, null],

            ['E', 1, '1', 'TOTAL CAMPUS AREA OF THE SCHOOL (IN SQR MTR)', '—', null, null, null],
            ['E', 2, '2', 'NO. AND SIZE OF THE CLASSSROOM (IN SQR MTR)', '—', null, null, null],
            ['E', 3, '3', 'NO. AND SIZE OF LABORATORIES INCLUDING COMPUTER LABS (IN SQR MTR)', '—', null, null, null],
            ['E', 4, '4', 'NO. AND SIZE OF LIBRARY (IN SQR MTR)', '—', null, null, null],
            ['E', 5, '5', 'INTERNET FACILITY (YES/NO)', 'YES', null, null, null],
            ['E', 6, '6', 'NO. OF GIRLS TOILETS', '—', null, null, null],
            ['E', 7, '7', 'NO. OF BOYS TOILETS', '—', null, null, null],
        ];

        foreach ($disclosures as $idx => [$section, $sr, $srLabel, $title, $details, $extra, $col3, $col4]) {
            DisclosureItem::create([
                'campus_id' => $campus->id,
                'section' => $section,
                'sr_no' => $sr,
                'sr_label' => $srLabel,
                'title' => $title,
                'details' => $details,
                'extra' => $extra,
                'col3' => $col3,
                'col4' => $col4,
                'sort_order' => $idx + 1,
            ]);
        }
    }
}
