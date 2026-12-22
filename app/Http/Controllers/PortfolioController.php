<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = [
            'name' => 'Cahyono',
            'role' => 'Mobile & Web Developer',
            'location' => 'Indramayu, West Java',
            'address' => 'Gabuskulon Village, Gabuswetan, Indramayu',
            'phone_display' => '081224580859',
            'phone_href' => 'tel:+6281224580859',
            'whatsapp_href' => 'https://wa.me/6281224580859',
            'email' => 'Cahyonoyonoidm2019@gmail.com',
            'handle' => '@Itz_cahyo',
            'linkedin_display' => 'linkedin.com/in/cah-yono',
            'linkedin_href' => 'https://www.linkedin.com/in/cah-yono',
            'summary' => 'Informatics Engineering graduate (D3) from Politeknik Negeri Indramayu with around 1.5 years of experience as a Mobile Developer. Experienced in building Android apps with Kotlin and cross-platform apps with Flutter, including multi-role systems for real estate, apartments, and cooperatives. Also experienced in web development with Laravel and React.',
        ];

        $projects = [
            [
                'id' => 'wirasakti',
                'index' => '01',
                'title' => 'Wirasakti Mobile',
                'subtitle' => 'Multi-role property marketing & booking app',
                'category' => 'mobile',
                'category_label' => 'Mobile App',
                'company' => 'PT Jubelse Land Indonesia',
                'period' => 'Dec 2024 – Dec 2025',
                'domain' => 'Real Estate',
                'mockup' => 'wirasakti',
                'description' => 'A housing marketing and unit booking application with multi-role access across internal departments in a single operational workflow.',
                'features' => [
                    'Unit marketing and house booking flow',
                    'Multi-role access for 7 internal departments',
                    'Cross-team workflow from land acquisition to mortgage approval',
                ],
                'roles' => ['Engineering', 'Land Acquisition', 'Marketing', 'Legal', 'KPR', 'Finance', 'BOD'],
                'tags' => ['Mobile', 'Multi-Role', 'Real Estate'],
            ],
            [
                'id' => 'paragon',
                'index' => '02',
                'title' => 'Paragon Mobile',
                'subtitle' => 'Apartment resident & operations app',
                'category' => 'mobile',
                'category_label' => 'Mobile App',
                'company' => 'PT Jubelse Land Indonesia',
                'period' => 'Dec 2024 – Dec 2025',
                'domain' => 'Property',
                'mockup' => 'paragon',
                'description' => 'A resident service app combining utility and maintenance billing, complaint tracking, homecare requests, and guest visit logs.',
                'features' => [
                    'IPL service charge and electricity bill payments',
                    'Unit complaints and homecare service bookings',
                    'Resident guest visit history log',
                    'Multi-role access for 7 internal departments',
                ],
                'roles' => ['7 Internal Departments', 'Residents'],
                'tags' => ['Mobile', 'Multi-Role', 'Apartments'],
            ],
            [
                'id' => 'kdkmp',
                'index' => '03',
                'title' => 'KDKMP App',
                'subtitle' => 'Village cooperative member platform',
                'category' => 'mobile',
                'category_label' => 'Mobile App',
                'company' => 'PT Jubelse Land Indonesia',
                'period' => 'Dec 2024 – Dec 2025',
                'domain' => 'Cooperative',
                'mockup' => 'kdkmp',
                'description' => 'An all-in-one app for village cooperative members covering savings and loans, daily essentials shopping, religious savings programs, and SHU dividend updates.',
                'features' => [
                    'Cooperative member savings and loan services',
                    'Grocery and pharmacy marketplace',
                    'Hajj/Umrah and Qurban savings plans',
                    'SHU (dividend) distribution information',
                ],
                'roles' => ['Cooperative Members'],
                'tags' => ['Mobile', 'Marketplace', 'Cooperative'],
            ],
            [
                'id' => 'kurir-kdkmp',
                'index' => '04',
                'title' => 'Kurir KDKMP',
                'subtitle' => 'Real-time delivery & digital proof app',
                'category' => 'mobile',
                'category_label' => 'Mobile App',
                'company' => 'PT Jubelse Land Indonesia',
                'period' => 'Dec 2024 – Dec 2025',
                'domain' => 'Logistics',
                'mockup' => 'kurir',
                'description' => 'A companion courier app for KDKMP to receive live orders, confirm deliveries with photo proof and digital signatures, and track delivery fee commissions.',
                'features' => [
                    'Real-time incoming order feed',
                    'Status updates with photo proof & digital signature',
                    'Courier delivery commission wallet',
                ],
                'roles' => ['Delivery Couriers'],
                'tags' => ['Mobile', 'Real-Time', 'Logistics'],
            ],
            [
                'id' => 'web-hcms',
                'index' => '05',
                'title' => 'Web HCMS',
                'subtitle' => 'Human Capital Management web system',
                'category' => 'web',
                'category_label' => 'Web App',
                'company' => 'PT Integrasia Utama',
                'period' => '4 months',
                'domain' => 'HR & Enterprise',
                'mockup' => 'hcms',
                'description' => 'Developed a web-based Human Capital Management system using Laravel and React in a 2-person engineering team.',
                'features' => [
                    'Laravel backend and React frontend architecture',
                    'Internal human resources management modules',
                    'Collaborative delivery in a 2-person team',
                ],
                'roles' => ['Web Developer (Team of 2)'],
                'tags' => ['Laravel', 'React', 'Web App'],
            ],
            [
                'id' => 'nawakara',
                'index' => '06',
                'title' => 'Nawakara Mobile',
                'subtitle' => 'Security daily reporting & attendance app',
                'category' => 'mobile',
                'category_label' => 'Mobile App',
                'company' => 'PT Integrasia Utama (Internship)',
                'period' => 'Jun – Dec 2023',
                'domain' => 'Field Operations',
                'mockup' => 'nawakara',
                'description' => 'A native Android app supporting daily field reports and shift attendance for security officers, built during an internship.',
                'features' => [
                    'Daily operational reporting for security personnel',
                    'On-site shift attendance check-in',
                    'Built natively with Kotlin & Android Studio',
                ],
                'roles' => ['Mobile Developer (Intern)'],
                'tags' => ['Kotlin', 'Android Studio', 'Mobile'],
            ],
        ];

        $academicProjects = [
            [
                'index' => 'A1',
                'title' => 'Learning Agenda App — SMAN 2 Indramayu',
                'type' => 'Academic Project',
                'stack' => 'Kotlin',
            ],
            [
                'index' => 'A2',
                'title' => 'Photography Service App Prototype',
                'type' => 'Academic Project',
                'stack' => 'Flutter',
            ],
            [
                'index' => 'A3',
                'title' => 'Online Game Top-Up App (Team Project)',
                'type' => 'Academic Project',
                'stack' => 'Laravel',
            ],
        ];

        $experiences = [
            [
                'role' => 'Mobile Developer',
                'company' => 'PT Jubelse Land Indonesia',
                'period' => 'Dec 2024 – Dec 2025',
                'type' => 'Full-Time',
                'items' => [
                    'Wirasakti Mobile — housing marketing & booking app with multi-role access for Engineering, Land Acquisition, Marketing, Legal, KPR, Finance, and BOD.',
                    'Paragon Mobile — apartment resident app for IPL & electricity payments, complaints, homecare, and guest history; multi-role across 7 internal departments.',
                    'KDKMP App — village cooperative member app with savings & loans, grocery & pharmacy marketplace, Hajj/Umrah & Qurban savings, and SHU info.',
                    'Kurir KDKMP — courier app featuring real-time orders, delivery status updates with photo/digital signature proof, and a commission wallet.',
                ],
            ],
            [
                'role' => 'Web Developer',
                'company' => 'PT Integrasia Utama',
                'period' => '4 months',
                'type' => 'Project',
                'items' => [
                    'Web HCMS — built a Human Capital Management web system with Laravel & React in a 2-person team.',
                ],
            ],
            [
                'role' => 'Mobile Developer (Intern)',
                'company' => 'PT Integrasia Utama',
                'period' => 'Jun – Dec 2023',
                'type' => 'Internship',
                'items' => [
                    'Nawakara Mobile — daily reporting and attendance app for security officers, built with Kotlin & Android Studio.',
                ],
            ],
        ];

        $education = [
            'degree' => 'Diploma in Informatics Engineering (D3)',
            'institution' => 'Politeknik Negeri Indramayu',
            'period' => '2021 – 2024',
            'gpa' => 'GPA 3.41 / 4.00',
            'note' => 'KMIPN Hackathon Participant',
        ];

        $certifications = [
            [
                'title' => 'Getting Started with Kotlin Programming',
                'issuer' => 'Dicoding',
                'date' => 'November 2024',
            ],
            [
                'title' => 'Junior Web Developer',
                'issuer' => 'Digital Talent Scholarship (VSGA)',
                'date' => 'August 2024',
            ],
            [
                'title' => 'Image & Video Content Design for Social Media',
                'issuer' => 'Karier.mu',
                'date' => 'June 2024',
            ],
        ];

        $skills = [
            'teknis' => [
                ['name' => 'Kotlin', 'group' => 'Mobile', 'context' => 'Nawakara Mobile, SMAN 2 Indramayu Agenda App, Dicoding certification'],
                ['name' => 'Flutter (Dart)', 'group' => 'Mobile', 'context' => 'Cross-platform mobile apps & photography service prototype'],
                ['name' => 'React Native', 'group' => 'Mobile', 'context' => 'Cross-platform mobile interface development'],
                ['name' => 'Laravel', 'group' => 'Web', 'context' => 'Web HCMS (PT Integrasia Utama) & team game top-up app'],
                ['name' => 'React', 'group' => 'Web', 'context' => 'Web HCMS frontend built in a 2-person team'],
                ['name' => 'PHP', 'group' => 'Web', 'context' => 'Backend development & Laravel foundation'],
                ['name' => 'MySQL', 'group' => 'Data', 'context' => 'Relational database modeling and queries'],
                ['name' => 'Redis', 'group' => 'Cache', 'context' => 'In-memory caching, session storage, and fast data lookup'],
                ['name' => 'Apache Kafka', 'group' => 'Messaging', 'context' => 'Event streaming and asynchronous message brokering'],
                ['name' => 'HTML & CSS', 'group' => 'Web', 'context' => 'Semantic markup and responsive layouts'],
                ['name' => 'UI/UX Design', 'group' => 'Design', 'context' => 'User flows, multi-role interfaces, and prototyping'],
            ],
            'tools' => [
                ['name' => 'Android Studio', 'group' => 'IDE', 'context' => 'Native Android development with Kotlin'],
                ['name' => 'Visual Studio Code', 'group' => 'IDE', 'context' => 'Day-to-day Flutter, Laravel, and React work'],
                ['name' => 'Docker Desktop', 'group' => 'Container', 'context' => 'Local containerized development and service setup'],
                ['name' => 'Postman', 'group' => 'API', 'context' => 'REST API testing, endpoint inspection, and debugging'],
                ['name' => 'pgAdmin', 'group' => 'Database', 'context' => 'PostgreSQL database management and SQL querying'],
                ['name' => 'Figma', 'group' => 'Design', 'context' => 'Wireframes, interface design, and prototypes'],
                ['name' => 'CorelDRAW', 'group' => 'Visual', 'context' => 'Graphic assets and content layouts'],
                ['name' => 'CapCut', 'group' => 'Media', 'context' => 'Short-form video editing for social media'],
                ['name' => 'Microsoft Office', 'group' => 'Productivity', 'context' => 'Technical documentation and reporting'],
            ],
            'soft' => [
                ['name' => 'Problem Solving', 'group' => 'Approach', 'context' => 'Translating multi-role department requirements into clear app flows'],
                ['name' => 'Teamwork', 'group' => 'Collaboration', 'context' => 'Experienced working in small engineering and academic project teams'],
                ['name' => 'Time Management', 'group' => 'Execution', 'context' => 'Shipping multiple mobile apps within tight production schedules'],
                ['name' => 'Self-Directed Learning', 'group' => 'Growth', 'context' => 'Continuously picking up mobile and web stacks through practice and certifications'],
            ],
        ];

        $tickerItems = [
            'Kotlin',
            'Flutter (Dart)',
            'React Native',
            'Laravel',
            'React',
            'PHP',
            'MySQL',
            'PostgreSQL',
            'Redis',
            'Kafka',
            'HTML & CSS',
            'UI/UX Design',
            'Android Studio',
            'Figma',
        ];

        return view('portfolio', compact(
            'profile',
            'projects',
            'academicProjects',
            'experiences',
            'education',
            'certifications',
            'skills',
            'tickerItems',
        ));
    }

    public function downloadCv(): Response
    {
        $path = public_path('files/CV-Cahyono.pdf');
        abort_unless(is_file($path), 404);

        $contents = file_get_contents($path);
        abort_if($contents === false, 500, 'Unable to read CV file.');

        return response($contents, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="CV-Cahyono.pdf"',
            'Content-Length' => (string) strlen($contents),
        ]);
    }
}
