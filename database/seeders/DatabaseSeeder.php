<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\DisclosureItem;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CampusProvisioner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@velammal.com'],
            [
                'name' => 'VBC Super Admin',
                'password' => Hash::make('SuperAdmin@2026'),
                'admin_password_encrypted' => 'SuperAdmin@2026',
                'role' => 'super_admin',
                'campus_id' => null,
            ]
        );

        // Full 29-school list: Vellore is ON (active); all other 28 are OFF by default
        $schools = [
            ['Velammal Bodhi Campus - Kolapakkam', 'kolapakkam', 'Kolapakkam, Chennai', 'Tamil Nadu', 'https://vbckolapakkam.com', false],
            ['Velammal Bodhi Campus - Vellore', 'vellore', 'Vellore', 'Tamil Nadu', 'https://vbcvellore.com', true],
            ['Velammal Bodhi Campus - Thanjavur', 'thanjavur', 'Thanjavur', 'Tamil Nadu', 'https://vbcthanjavur.com', false],
            ['Velammal Bodhi Campus - Kanchipuram', 'kanchipuram', 'Kanchipuram', 'Tamil Nadu', 'https://vbckanchipuram.com', false],
            ['Velammal Bodhi Campus - Kumbakonam', 'kumbakonam', 'Kumbakonam', 'Tamil Nadu', 'https://vbckumbakonam.com', false],
            ['Velammal Bodhi Campus - Erode', 'erode', 'Erode', 'Tamil Nadu', 'https://vbcerode.com', false],
            ['Velammal Bodhi Campus - Karur', 'karur', 'Karur', 'Tamil Nadu', 'https://vbckarur.com', false],
            ['Velammal Bodhi Campus - Coimbatore', 'coimbatore', 'Coimbatore', 'Tamil Nadu', 'https://vbccoimbatore.com', false],
            ['Velammal Bodhi Campus - Trichy', 'trichy', 'Trichy', 'Tamil Nadu', 'https://vbctrichy.com', false],
            ['Velammal Bodhi Campus - Dindigul', 'dindigul', 'Dindigul', 'Tamil Nadu', 'https://vbcdindigul.com', false],
            ['Velammal Bodhi Campus - Kallakurichi', 'kallakurichi', 'Kallakurichi', 'Tamil Nadu', 'https://vbckallakurichi.com', false],
            ['Velammal Bodhi Campus - Attur', 'attur', 'Attur', 'Tamil Nadu', 'https://vbcattur.com', false],
            ['Velammal Bodhi Campus - Pondicherry', 'pondicherry', 'Pondicherry', 'Puducherry', 'https://vbcpondicherry.com', false],
            ['Velammal Bodhi Campus - Namakkal', 'namakkal', 'Namakkal', 'Tamil Nadu', 'https://vbcnamakkal.com', false],
            ['Velammal Bodhi Campus - Tondiarpet', 'tondiarpet', 'Tondiarpet, Chennai', 'Tamil Nadu', 'https://vbctondiarpet.com', false],
            ['Velammal Bodhi Campus - Chidambaram', 'chidambaram', 'Chidambaram', 'Tamil Nadu', 'https://vbcchidambaram.com', false],
            ['Velammal Bodhi Campus - Tiruvallur', 'tiruvallur', 'Tiruvallur', 'Tamil Nadu', 'https://vbctiruvallur.com', false],
            ['Velammal Bodhi Campus - Salem', 'salem', 'Salem', 'Tamil Nadu', 'https://vbcsalem.com', false],
            ['Velammal Vision Campus - Ponneri', 'ponneri-vision', 'Ponneri', 'Tamil Nadu', 'https://vbcponneri.com', false],
            ['Velammal Bodhi Campus - Pollachi', 'pollachi', 'Pollachi', 'Tamil Nadu', 'https://vbcpollachi.com', false],
            ['Velammal Bodhi Campus - Porur', 'porur', 'Porur, Chennai', 'Tamil Nadu', 'https://vbcporur.com', false],
            ['Velammal Bodhi Campus - Bangalore (Magadi)', 'bangalore-magadi', 'Magadi Road, Bengaluru', 'Karnataka', 'https://vbcmagadi.com', false],
            ['Velammal Bodhi Campus - Bangalore (Yelahanka)', 'bangalore-yelahanka', 'Yelahanka, Bengaluru', 'Karnataka', 'https://vbcyelahanka.com', false],
            ['Velammal Bodhi Campus - Margondanahalli', 'margondanahalli', 'Margondanahalli, Bengaluru', 'Karnataka', 'https://vbcmargondanahalli.com', false],
            ['Velammal Bodhi Campus - Vellore (Sathuvachari)', 'vellore-sathuvachari', 'Sathuvachari, Vellore', 'Tamil Nadu', 'https://vbcsathuvachari.com', false],
            ['Velammal Bodhi Campus - Pudukottai', 'pudukottai', 'Pudukottai', 'Tamil Nadu', 'https://vbcpudukottai.com', false],
            ['Velammal Bodhi Campus - Cuddalore', 'cuddalore', 'Cuddalore', 'Tamil Nadu', 'https://vbccuddalore.com', false],
            ['Velammal Bodhi Campus - Kunrathur', 'kunrathur', 'Kunrathur, Chennai', 'Tamil Nadu', 'https://vbckunrathur.com', false],
            ['Velammal Bodhi Campus - Salem (Ammapet)', 'salem-ammapet', 'Ammapet, Salem', 'Tamil Nadu', 'https://vbcammapet.com', false],
        ];

        $vellore = null;

        foreach ($schools as [$name, $slug, $city, $state, $domain, $isActive]) {
            $picklist = str_replace('Velammal Bodhi Campus - ', 'VBC - ', $name);

            $campus = Campus::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'city' => $city,
                    'state' => $state,
                    'domain' => $domain,
                    'preferred_campus_value' => $picklist,
                    'is_active' => $isActive,
                ]
            );

            if ($slug === 'vellore') {
                $vellore = $campus;
            } else {
                CampusProvisioner::provision($campus, [
                    'address' => $name . ', ' . $city . ', ' . $state,
                    'email' => str_replace('-', '', $slug) . '@velammalbodhicampus.com',
                ]);

                $adminEmail = 'vbc' . str_replace('-', '', $slug) . '@gmail.com';
                $adminPass = 'Vbc' . Str::studly($slug) . '@123';

                User::updateOrCreate(
                    ['email' => $adminEmail],
                    [
                        'name' => $name . ' Admin',
                        'password' => Hash::make($adminPass),
                        'admin_password_encrypted' => $adminPass,
                        'role' => 'admin',
                        'campus_id' => $campus->id,
                    ]
                );
            }
        }

        User::updateOrCreate(
            ['email' => 'vbcvellore@gmail.com'],
            [
                'name' => 'VBC Vellore Admin',
                'password' => Hash::make('Vbcvellore@123'),
                'admin_password_encrypted' => 'Vbcvellore@123',
                'role' => 'admin',
                'campus_id' => $vellore->id,
            ]
        );

        // Seed exact 7 sections from https://vbcvellore.com/disclosures for Vellore
        DisclosureItem::where('campus_id', $vellore->id)->orWhereNull('campus_id')->delete();

        $disclosures = [
            ['A', 1, '1', 'NAME OF THE SCHOOL', 'VELAMMAL BODHI CAMPUS', null, null, null, null],
            ['A', 2, '2', 'AFFILIATION NUMBER (IF APPLICABLE)', '1930923', null, null, null, null],
            ['A', 3, '3', 'SCHOOL CODE (IF APPLICABLE)', '56480', null, null, null, null],
            ['A', 4, '4', 'COMPLETE ADDRESS WITH PIN CODE', 'EZHIL NAGAR, PERIYA ALLAPURAM, THORAPADI POST, VELLORE – 632 002, TAMILNADU', null, null, null, null],
            ['A', 5, '5', 'PRINCIPAL NAME & QUALIFICATION', 'ALAGAR C., M.SC., M.ED.', null, null, null, null],
            ['A', 6, '6', 'SCHOOL MAIL ID', 'vellore@velammalbodhicampus.com', null, null, null, null],

            ['B', 1, '1', 'COPIES OF AFFILIATION/UPGRADATION LETTER AND RECENT EXTENSION OF AFFILIATION IF ANY', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/ETsCZSJMWerZqQZ3aor4TRrCldyZ2SDTI0mmchOk.pdf'],
            ['B', 2, '2', 'COPIES OF SOCIETIES/TRUST/COMPANY REGISTRATION/RENEWAL CERTIFICATE, AS APPLICABLE', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/WrNNNHOeigcxi5dhEpGeh0Qyk4huHoGY9kwGzQOW.pdf'],
            ['B', 3, '3', 'COPY OF NO OBJECTION CERTIFICATE (NOC) ISSUED, IF APPLICABLE BY THE STATE GOVT/UT', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/Ni0HQ37d8k0etDA2y3Twr9NK5rL4Xd9fSpehzBkX.pdf'],
            ['B', 4, '4', 'COPIES OF RECOGNITION CERTIFICATE UNDER RTE ACT 2009, AND ITS RENEWAL IF APPLICABLE', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/6cAxOVOhWoosZVV2CJvAhEsHZt1qeCwH9abXBCTE.pdf'],
            ['B', 5, '5', 'COPY OF VALID BUILDING SAFETY CERTIFICATE AS PER THE NATIONAL BUILDING CODE', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/CCKvYT1x40NH6AzGCEEelHz4dLKIgDMhJEeaJcB8.pdf'],
            ['B', 6, '6', 'COPY OF VALID FIRE SAFETY CERTIFICATE ISSUED BY THE COMPETENT AUTHORITY', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/rBYyQRNokkGRd2wWapTm6AZbyFE4lHvVfvyqPnnE.pdf'],
            ['B', 7, '7', 'COPY OF THE DEO CERTIFICATE SUBMITTED BY THE SCHOOL FOR AFFILIATION/UPGRADATION/EXTENSION OF AFFILIATION OR SELF CERTIFICATION BY SCHOOL', null, null, null, null, null],
            ['B', 8, '8', 'COPIES OF VALID WATER, HEALTH AND SANITATION CERTIFICATES', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/ct8kqmW2mlEnLXPbLp1IiMwZZi6gadwb6XrjiqEB.pdf'],

            ['C', 1, '1', 'FEE STRUCTURE OF THE SCHOOL', null, null, null, null, null],
            ['C', 2, '2', 'ANNUAL ACADEMIC CALENDER', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/sSsULRgdWYvL0iYDdY1Kl3vDAf9l6A3znDoIDDDS.pdf'],
            ['C', 3, '3', 'LIST OF SCHOOL MANAGEMENT COMMITTEE (SMC)', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/F0ExjESiWz02sQQloW1rH4SQm6XoN8oTGFWnXfdx.pdf'],
            ['C', 4, '4', 'LIST OF PARENT TEACHER ASSOCIATION (PTA) MEMBERS', null, null, null, null, 'https://vbc-sites.s3.ap-south-1.amazonaws.com/vbc-vellore/disclosures/xB8O3rl1C7xFEXCt8GF9FmpIbShaVcJvUntDmE0T.pdf'],

            ['X', 1, '1', '2025-26', '156', '156', '100', '-', null],
            ['X', 2, '2', '2024-25', '117', '117', '100', '-', null],
            ['X', 3, '3', '2023-24', '93', '93', '100', '-', null],

            ['XII', 1, '1', '2025-26', '122', '120', '98.36', '-', null],
            ['XII', 2, '2', '2024-25', '136', '135', '99.26', '-', null],
            ['XII', 3, '3', '2023-24', '82', '82', '100', '-', null],

            ['D', 1, '1', 'PRINCIPAL', '1', 'ALAGAR C., M.SC., M.ED.', null, null, null],
            ['D', 2, '2', 'VICE PRINCIPAL', '1', 'GEETHA S., M.S., M.PHIL., B.ED.', null, null, null],
            ['D', 3, '3', 'HEADMISTRESS/HEADMASTER', '-', '-', null, null, null],
            ['D', 4, '4.', 'TOTAL NO. OF TEACHERS', '-', '-', null, null, null],
            ['D', 5, '4.1', 'PGT', '13', null, null, null, null],
            ['D', 6, '4.2', 'TGT', '30', null, null, null, null],
            ['D', 7, '4.3', 'PRT', '27', null, null, null, null],
            ['D', 8, '5', 'TEACHERS SECTION RATIO', '1:1:5', null, null, null, null],
            ['D', 9, '6', 'DETAILS OF SPECIAL EDUCATOR', '1', null, null, null, null],
            ['D', 10, '7', 'DETAILS OF COUNSELLOR & WELLNESS TEACHER', '2', null, null, null, null],

            ['E', 1, '1', 'TOTAL CAMPUS AREA OF THE SCHOOL (IN SQR MTR)', '19748.65 SQ.MTRS.', null, null, null, null],
            ['E', 2, '2', 'NO. AND SIZE OF THE CLASSSROOM (IN SQR MTR)', 'CLASSROOM – 78 NOS.; 47 SQ.MTRS.', null, null, null, null],
            ['E', 3, '3', 'NO. AND SIZE OF LABORATORIES INCLUDING COMPUTER LABS (IN SQR MTR)', 'LABORATORY – 6 NOS.; 59 SQ.MTRS.', null, null, null, null],
            ['E', 4, '4', 'NO. AND SIZE OF LIBRARY (IN SQR MTR)', 'LIBRARY – 1 NO.; 112 SQ.MTRS.', null, null, null, null],
            ['E', 5, '5', 'INTERNET FACILITY (YES/NO)', 'YES', null, null, null, null],
            ['E', 6, '6', 'NO. OF GIRLS TOILETS', '110', null, null, null, null],
            ['E', 7, '7', 'NO. OF BOYS TOILETS', '59', null, null, null, null],
            ['E', 8, '8', 'NO. OF CWSN TOILETS', '6', null, null, null, null],
        ];

        foreach ($disclosures as $idx => [$section, $sr, $srLabel, $title, $details, $extra, $col3, $col4, $docPath]) {
            DisclosureItem::create([
                'campus_id' => $vellore->id,
                'section' => $section,
                'sr_no' => $sr,
                'sr_label' => $srLabel,
                'title' => $title,
                'details' => $details,
                'extra' => $extra,
                'col3' => $col3,
                'col4' => $col4,
                'document_path' => $docPath,
                'sort_order' => $idx + 1,
            ]);
        }

        $defaults = [
            'seo_city' => 'Vellore',
            'seo_state' => 'Tamil Nadu',
            'seo_title' => 'Velammal Bodhi Campus – Vellore | Best CBSE School in Vellore, Tamil Nadu',
            'seo_description' => 'Velammal Bodhi Campus – Vellore: CBSE Affiliated residential & co-educational school with integrated IIT-JEE, NEET & Olympiad foundation. Admissions open 2027–28.',
            'seo_keywords' => 'Velammal Bodhi Campus Vellore, CBSE school in Vellore, best school in Vellore, IIT JEE NEET school Vellore',
            'footer_mission' => 'Velammal Bodhi Campus – Vellore blends rigorous CBSE academics with integrated IIT-JEE, NEET & Olympiad foundation and holistic character development.',
            'footer_address' => config('campus.address'),
            'footer_phones' => implode(' / ', config('campus.phones')),
            'footer_email' => config('campus.email'),
            'footer_facebook' => config('campus.social.facebook'),
            'footer_instagram' => config('campus.social.instagram'),
            'footer_youtube' => config('campus.social.youtube'),
        ];

        foreach ($defaults as $key => $val) {
            SiteSetting::updateOrCreate(['campus_id' => $vellore->id, 'key' => $key], ['value' => $val]);
        }
    }
}
