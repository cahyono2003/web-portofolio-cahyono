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
            'summary' => 'Informatics Engineering graduate (D3) from Politeknik Negeri Indramayu with 3 years of experience as a Mobile & Web Developer. Skilled in building native Android and cross-platform mobile apps with Kotlin and Flutter for real estate, apartments, and cooperatives, as well as full-stack web applications and HRIS platforms using Laravel and React with multi-role access, 2FA gateway authentication, and Kafka/REST API integration.',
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
                'overview' => 'Wirasakti Mobile is an application designed to simplify digital housing management and property marketing. Users can book houses directly from their mobile devices. The app also supports internal operations across 8 department roles (Engineering, Land Acquisition, Marketing, Legal, KPR, Finance, and BOD), each equipped with role-specific features to speed up workflows and improve cross-team coordination.',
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
                'overview' => 'Paragon Mobile is an application that digitizes apartment services. Residents can pay IPL service charges and electricity bills, submit complaints, access homecare services, view guest visit history, and more. The app also supports internal management with a multi-role system across 7 departments (Engineering, Security, Finance, Customer Service, Collection, Cleaning Service, and BOD), making operations more efficient, integrated, and well-documented.',
                'features' => [
                    'IPL service charge and electricity bill payments',
                    'Unit complaints and homecare service bookings',
                    'Resident guest visit history log',
                    'Multi-role access for 7 internal departments',
                ],
                'roles' => ['Residents', 'Engineering', 'Security', 'Finance', 'Customer Service', 'Collection', 'Cleaning Service', 'BOD'],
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
                'overview' => 'KDKMP App is a mobile application designed for members of Koperasi Desa/Kelurahan Merah Putih in Tangerang Regency. Through the app, members can manage savings and loan transactions—depositing principal, mandatory, and voluntary savings, applying for and repaying cooperative loans, and withdrawing savings anytime without visiting the cooperative office. It also includes a grocery and pharmacy marketplace with direct home delivery, dedicated savings programs such as Hajj/Umrah and Qurban complete with progress meters, and transparent access to system-calculated personal Sisa Hasil Usaha (SHU) shares. Members can also read cooperative news, download AD/ART bylaws documents, and access digital financial literacy materials on cooperative money management.',
                'features' => [
                    'Principal, mandatory & voluntary savings, loan applications, repayments, and withdrawals',
                    'Grocery and pharmacy marketplace with home delivery',
                    'Hajj/Umrah and Qurban savings programs with progress meters',
                    'Transparent system-calculated SHU (dividend) distribution access',
                    'Cooperative news, AD/ART document downloads, and digital financial education',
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
                'overview' => 'Kurir KDKMP is built specifically for cooperative courier partners and logistics drivers responsible for delivering KDKMP marketplace orders and handling other cooperative goods distribution. Couriers receive real-time order lists complete with destination addresses, optimal routes, and estimated delivery times, then update delivery statuses—from picked up and in transit to delivered—with photo proof or a digital signature that automatically syncs to the member app and admin web portal. The app also features a digital wallet tracking per-delivery shipping commissions with bank account withdrawal requests, along with an education hub containing delivery SOPs, customer service standards, and safe driving guidelines to ensure reliable, professional logistics service.',
                'features' => [
                    'Real-time order queue with destination details, optimal routes & ETA',
                    'Live status tracking synced with photo proof & digital signature',
                    'Shipping commission digital wallet with bank withdrawal requests',
                    'Courier education center with delivery SOPs, service standards & safety guides',
                ],
                'roles' => ['Delivery Couriers'],
                'tags' => ['Mobile', 'Real-Time', 'Logistics'],
            ],
            [
                'id' => 'web-hcms',
                'index' => '05',
                'title' => 'HCMS Apps',
                'subtitle' => 'Human Capital Management (HRIS) web system',
                'category' => 'web',
                'category_label' => 'Web App',
                'company' => 'PT Integrasia Utama',
                'period' => '4 months',
                'domain' => 'HR & Enterprise',
                'mockup' => 'hcms',
                'description' => 'A web-based HRIS built with Laravel and React in a 2-person team, featuring 2FA gateway authentication, payroll, and Kafka/REST API integration.',
                'overview' => 'HCMS Apps is a web-based Human Resource Information System (HRIS) built with Laravel and React in a 2-person engineering team. For access security, authentication is secured with Two-Factor Authentication (2FA) and integrated with a centralized auth portal routed through an API gateway—allowing users to sign in once, view connected applications, and open HCMS directly into its main dashboard without logging in separately. The platform also synchronizes data with other applications via Apache Kafka and REST APIs, covering end-to-end HR operations from employee records and organizational structure management to automated payroll calculation.',
                'features' => [
                    '2FA security & centralized SSO login via API gateway app launcher',
                    'End-to-end HRIS modules: employee records, organization structure & payroll calculation',
                    'Cross-application data integration powered by Apache Kafka & REST APIs',
                    'Laravel backend & React frontend built collaboratively in a 2-person team',
                ],
                'roles' => ['Web Developer (Team of 2)'],
                'tags' => ['Laravel', 'React', 'Kafka', 'REST API'],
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
                'overview' => 'Nawakara is an application used by field security officers to simplify periodic daily report logging and attendance tracking. The Nawakara Mobile app was developed using the Kotlin programming language and Android Studio.',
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
