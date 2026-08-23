<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\BlogPost;
use App\Models\ClientLogo;
use App\Models\FooterLink;
use App\Models\NavItem;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->delete();
        Product::query()->delete();
        Service::query()->delete();
        ProcessStep::query()->delete();
        Achievement::query()->delete();
        Testimonial::query()->delete();
        ClientLogo::query()->delete();
        BlogPost::query()->delete();
        NavItem::query()->delete();
        FooterLink::query()->delete();
        SocialLink::query()->delete();

        $this->seedSettings();
        $this->seedProducts();
        $this->seedServices();
        $this->seedProcessSteps();
        $this->seedAchievements();
        $this->seedTestimonials();
        $this->seedClientLogos();
        $this->seedBlogPosts();
        $this->seedNavItems();
        $this->seedFooterLinks();
        $this->seedSocialLinks();

        Cache::forget('vrx.site.payload');
    }

    protected function seedSettings(): void
    {
        $settings = [
            'brand' => [
                'name' => 'BYNNAS',
                'tagline' => 'Bynnas IT Solutions provides operational software for retail, hospitality, pharmacy, and transport organizations.',
            ],
            'seo' => [
                'title' => 'Bynnas — IT Solutions',
                'description' => 'Bynnas makes POS, restaurant, pharmacy, fleet, and portal systems. We build them, deploy them, train your staff, and keep them running.',
            ],
            'hero' => [
                'title' => 'We build software that',
                'title_highlight' => 'runs your business',
                'description' => 'Bynnas makes POS, restaurant, pharmacy, fleet, and portal systems. We build them, deploy them, train your staff, and keep them running.',
                'primary_label' => 'See our products',
                'primary_href' => '#suite',
                'ghost_label' => 'How we work',
                'ghost_href' => '#what-we-do',
                'pillars' => [
                    [
                        'title' => 'Built for your workflow',
                        'text' => 'Not generic tools — software shaped around how your team actually operates.',
                    ],
                    [
                        'title' => 'Stable in production',
                        'text' => 'Tested, deployed, and running in live environments every day.',
                    ],
                    [
                        'title' => 'We stay after launch',
                        'text' => 'Training, fixes, and updates — we don\'t disappear after go-live.',
                    ],
                ],
            ],
            'suite' => [
                'title' => 'Our products',
                'subtitle' => 'Five systems. One connected platform. Pick what you need.',
            ],
            'services' => [
                'kicker' => 'What we do',
                'title' => "Full cycle — from first line of code\nto training your staff",
                'subtitle' => 'We handle everything. You focus on running your business.',
            ],
            'process' => [
                'kicker' => 'How we deliver',
                'title' => 'Clear steps. No surprises.',
                'description' => 'Same process every time. You know what is happening, when it is happening, and who is responsible.',
            ],
            'mission' => [
                'title' => 'Ready to talk?',
                'description' => 'Tell us what you\'re working with. We\'ll figure out how Bynnas fits.',
                'cta_label' => 'Get in touch',
                'cta_href' => '#contact',
                'metrics' => [
                    ['value' => '24/7', 'label' => 'Support availability'],
                    ['value' => '98.6%', 'label' => 'Platform uptime (30-day)'],
                    ['value' => '12,500+', 'label' => 'Users on our systems'],
                    ['value' => '5', 'label' => 'Products in production'],
                ],
            ],
            'clients' => [
                'kicker' => 'Client Stories',
                'title' => 'Trusted by teams that rely on their software',
                'subtitle' => 'Real feedback from real operators — not cherry-picked marketing quotes.',
                'logos_label' => 'Our clients include',
            ],
            'blog' => [
                'kicker' => 'Insights',
                'title' => 'From the Bynnas desk',
                'subtitle' => 'Short, practical notes on software, cloud, integration, and delivery.',
                'index_title' => 'All articles',
                'index_intro' => 'Practical writing on custom software, integration, cloud, security, and delivery — built for teams that rely on their systems every day.',
            ],
            'contact' => [
                'email' => 'bynnasit@gmail.com',
                'phone' => '01781165054',
                'website' => 'https://bynnas.com',
                'copyright' => 'BYNNAS IT SOLUTIONS',
            ],
        ];

        foreach ($settings as $group => $keys) {
            foreach ($keys as $key => $value) {
                SiteSetting::query()->create([
                    'group' => $group,
                    'key' => $key,
                    'value' => $value,
                ]);
            }
        }
    }

    protected function seedProducts(): void
    {
        $products = [
            [
                'slug' => 'restors',
                'title' => 'Bynnas Restora',
                'short_name' => 'Restora',
                'kicker' => 'Restaurants',
                'industry' => 'Hospitality',
                'text' => 'Table management, kitchen tickets, and billing — built for busy restaurants.',
                'lead' => 'When service is full and the kitchen is slammed, Restora keeps orders flowing and tables turning.',
                'hook' => 'Turn more tables. Lose fewer tickets.',
                'cta_label' => 'Request Restora',
                'win' => 'Orders hit the kitchen the moment they are placed — so your floor can grab every rush without chaos.',
                'accent' => '#f59e0b',
                'icon' => 'headset',
                'face' => 'restora',
                'featured' => true,
                'sections' => [
                    [
                        'title' => 'Front of house',
                        'text' => 'Tables, reservations, and waitlists in one view. Hosts know what\'s available without shouting across the room.',
                    ],
                    [
                        'title' => 'Kitchen flow',
                        'text' => 'Orders appear on the pass as they\'re placed. No handwriting, no lost tickets, no confusion.',
                    ],
                    [
                        'title' => 'Works under pressure',
                        'text' => 'Friday night rush? The system holds. Simple screens, fast response, no crashes.',
                    ],
                ],
                'points' => [
                    'Table & floor control',
                    'Kitchen tickets',
                    'Reservations',
                    'Guest tracking',
                    'Order modifiers',
                    'Split billing',
                    'Staff shifts',
                    'Sales reports',
                ],
            ],
            [
                'slug' => 'webpos',
                'title' => 'Bynnas Webpos',
                'short_name' => 'Webpos',
                'kicker' => 'Retail',
                'industry' => 'Retail & POS',
                'text' => 'Cloud POS for billing, stock, and daily reports. Fast at the counter.',
                'lead' => 'Your cashiers scan, bill, and move on. Stock updates automatically. End of day takes five minutes.',
                'hook' => 'Faster checkout. Cleaner close.',
                'cta_label' => 'Request Webpos',
                'win' => 'Every sale is captured at the counter — stock and reports stay accurate without end-of-day guesswork.',
                'accent' => '#8b5cf6',
                'icon' => 'cube',
                'face' => 'webpos',
                'featured' => false,
                'sections' => [
                    [
                        'title' => 'Quick checkout',
                        'text' => 'Scan, total, receipt. Designed for queues. No extra clicks, no lag.',
                    ],
                    [
                        'title' => 'Stock stays accurate',
                        'text' => 'Every sale adjusts inventory. You know what\'s on the shelf without counting.',
                    ],
                    [
                        'title' => 'Clean close',
                        'text' => 'Cash-up, returns, and sales reports — all ready when the day ends.',
                    ],
                ],
                'points' => [
                    'Cloud billing',
                    'Live inventory',
                    'Multi-payment',
                    'Receipts & returns',
                    'Barcode ready',
                    'Cashier roles',
                    'Daily reports',
                    'Multi-counter',
                ],
            ],
            [
                'slug' => 'port',
                'title' => 'Bynnas Port',
                'short_name' => 'Port',
                'kicker' => 'Operations',
                'industry' => 'Operations',
                'text' => 'One dashboard for your entire operation. See what\'s happening across all products.',
                'lead' => 'Port pulls data from Restora, Webpos, Pharma, and Bus into one screen. Everyone sees the same numbers.',
                'hook' => 'One truth for the whole operation.',
                'cta_label' => 'Request Port',
                'win' => 'When every branch feeds one dashboard, management can grab the real numbers and act the same day.',
                'accent' => '#06b6d4',
                'icon' => 'phone',
                'face' => 'core',
                'featured' => false,
                'sections' => [
                    [
                        'title' => 'One view',
                        'text' => 'Management and floor staff look at the same data. No conflicting spreadsheets.',
                    ],
                    [
                        'title' => 'Cross-product',
                        'text' => 'Sales, tickets, prescriptions, fleet status — all feeding into one place.',
                    ],
                    [
                        'title' => 'Access control',
                        'text' => 'Everyone sees what they need. Nobody sees what they shouldn\'t.',
                    ],
                ],
                'points' => [
                    'Unified dashboard',
                    'Role-based access',
                    'Partner portals',
                    'Live data',
                    'Cross-product reports',
                    'Team directory',
                    'Activity feed',
                    'Secure login',
                ],
            ],
            [
                'slug' => 'pharma',
                'title' => 'Bynnas Pharma',
                'short_name' => 'Pharma',
                'kicker' => 'Pharmacy',
                'industry' => 'Pharmacy',
                'text' => 'Inventory, dispensing, and compliance for pharmacy operations.',
                'lead' => 'Track batches, manage expiry, process prescriptions, and keep clean records for audits.',
                'hook' => 'Dispense with confidence.',
                'cta_label' => 'Request Pharma',
                'win' => 'Batches, expiry, and prescriptions stay linked — so every dispense is tracked and audit-ready.',
                'accent' => '#10b981',
                'icon' => 'pano',
                'face' => 'ops',
                'featured' => false,
                'sections' => [
                    [
                        'title' => 'Stock control',
                        'text' => 'Batches, quantities, expiry dates — all visible. Nothing expires without warning.',
                    ],
                    [
                        'title' => 'Dispensing',
                        'text' => 'Prescription workflow with checks and records. Accurate even when the queue is long.',
                    ],
                    [
                        'title' => 'Audit-ready',
                        'text' => 'Logs, access levels, and reports that meet compliance requirements without extra work.',
                    ],
                ],
                'points' => [
                    'Batch tracking',
                    'Expiry alerts',
                    'Prescriptions',
                    'Dispense records',
                    'Supplier logs',
                    'Controlled drugs',
                    'Staff access',
                    'Compliance reports',
                ],
            ],
            [
                'slug' => 'bus',
                'title' => 'Bus Bynnas',
                'short_name' => 'Bus',
                'kicker' => 'Transport',
                'industry' => 'Transport',
                'text' => 'Routes, schedules, tickets, and fleet status in one system.',
                'lead' => 'Dispatch sees what\'s on the road. Tickets connect to vehicles. Finance sees revenue.',
                'hook' => 'Routes, tickets, and fleet in sync.',
                'cta_label' => 'Request Bus',
                'win' => 'Dispatch and finance see the same picture — so every booking and departure is easy to grab and run.',
                'accent' => '#6366f1',
                'icon' => 'bus',
                'face' => 'hands',
                'featured' => false,
                'sections' => [
                    [
                        'title' => 'Clear dispatch',
                        'text' => 'Routes and departures laid out clearly. Drivers know where they\'re going.',
                    ],
                    [
                        'title' => 'Ticketing',
                        'text' => 'Booking to boarding, connected to the live fleet picture.',
                    ],
                    [
                        'title' => 'Everything linked',
                        'text' => 'Transport and commercial data in one system — dispatch and finance speak the same language.',
                    ],
                ],
                'points' => [
                    'Route planning',
                    'Schedules',
                    'Ticketing',
                    'Vehicle tracking',
                    'Driver assignments',
                    'Fleet status',
                    'Revenue reports',
                    'Alerts',
                ],
            ],
        ];

        foreach ($products as $i => $product) {
            Product::query()->create([
                ...$product,
                'image' => null,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedServices(): void
    {
        $services = [
            [
                'slug' => 'build',
                'title' => 'Custom Software',
                'kicker' => 'Development',
                'num' => '01',
                'text' => 'We write software for your specific business — not a template you have to fight with.',
                'lead' => 'Tell us how your team works and we\'ll build the system around that. POS counters, kitchens, pharmacies, fleets — we\'ve done it.',
                'accent' => '#06b6d4',
                'icon' => 'cube',
                'face' => 'pos',
                'pos' => 'tl',
                'sections' => [
                    [
                        'title' => 'Your business, your rules',
                        'text' => 'We start by learning your roles, your receipts, your stock logic. Then we build screens your staff will use without a manual.',
                    ],
                    [
                        'title' => 'Clean and fast',
                        'text' => 'No bloat, no unnecessary features. The interface stays out of the way so people can focus on customers.',
                    ],
                ],
                'points' => ['Built to your specs', 'Modular codebase', 'Staff-friendly UI', 'Grows with you'],
            ],
            [
                'slug' => 'integrate',
                'title' => 'Integration',
                'kicker' => 'Connectivity',
                'num' => '02',
                'text' => 'We connect your POS, portal, pharmacy, and fleet tools so they talk to each other.',
                'lead' => 'No more switching between five different systems. One login, one data layer, one picture of your business.',
                'accent' => '#7c3aed',
                'icon' => 'phone',
                'face' => 'core',
                'pos' => 'tr',
                'sections' => [
                    [
                        'title' => 'Everything in one place',
                        'text' => 'Sales from Webpos, orders from Restora, prescriptions from Pharma — all visible in Port without duplicate entry.',
                    ],
                    [
                        'title' => 'Tested with your team',
                        'text' => 'We don\'t just plug things together and leave. Your staff test it, we fix what doesn\'t work, then it goes live.',
                    ],
                ],
                'points' => ['Shared data', 'Live sync', 'Staff-tested', 'One report source'],
            ],
            [
                'slug' => 'deploy',
                'title' => 'Deployment',
                'kicker' => 'Infrastructure',
                'num' => '03',
                'text' => 'We host it, configure it, and make sure it\'s running when your doors open.',
                'lead' => 'Cloud hosting, user accounts, backups, monitoring — we handle the infrastructure so you don\'t have to.',
                'accent' => '#10b981',
                'icon' => 'headset',
                'face' => 'ai',
                'pos' => 'bl',
                'sections' => [
                    [
                        'title' => 'Go-live done right',
                        'text' => 'We plan the cutover, set up the environment, and make sure day one feels normal — not chaotic.',
                    ],
                    [
                        'title' => 'Stays up',
                        'text' => 'Monitoring runs in the background. If something goes wrong, we know before you do.',
                    ],
                ],
                'points' => ['Cloud hosting', 'Planned rollout', 'Backups included', 'High uptime'],
            ],
            [
                'slug' => 'support',
                'title' => 'Training & Support',
                'kicker' => 'After launch',
                'num' => '04',
                'text' => 'We train your people on the live system and stay available for fixes and updates.',
                'lead' => 'Go-live is not goodbye. We train the staff, then stay on call for the long run.',
                'accent' => '#ec4899',
                'icon' => 'pano',
                'face' => 'ops',
                'pos' => 'br',
                'sections' => [
                    [
                        'title' => 'Real training',
                        'text' => 'Cashiers, pharmacists, dispatchers — everyone learns on the actual system they\'ll use tomorrow.',
                    ],
                    [
                        'title' => 'Ongoing care',
                        'text' => 'Software updates, bug fixes, and a real person to call when you need help.',
                    ],
                ],
                'points' => ['Hands-on training', 'Regular updates', 'Fast response', 'Long-term partner'],
            ],
        ];

        foreach ($services as $i => $service) {
            Service::query()->create([
                ...$service,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedProcessSteps(): void
    {
        $steps = [
            ['n' => '01', 'title' => 'Understand', 'text' => 'We sit with your team and learn what they actually need.'],
            ['n' => '02', 'title' => 'Plan', 'text' => 'We design the system — screens, roles, data, integrations.'],
            ['n' => '03', 'title' => 'Build', 'text' => 'Development and testing happen with your input, not in isolation.'],
            ['n' => '04', 'title' => 'Deploy', 'text' => 'We set up hosting, migrate data, and go live with you.'],
            ['n' => '05', 'title' => 'Train', 'text' => 'Your staff learn on the real system, not a slide deck.'],
            ['n' => '06', 'title' => 'Support', 'text' => 'Updates, fixes, and a call when something needs attention.'],
        ];

        foreach ($steps as $i => $step) {
            ProcessStep::query()->create([
                ...$step,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedAchievements(): void
    {
        $items = [
            ['value' => '5', 'label' => 'Products', 'mark' => 'ai'],
            ['value' => '120+', 'label' => 'Deployments', 'mark' => 'pos'],
            ['value' => '98%', 'label' => 'Uptime', 'mark' => 'core'],
            ['value' => '24/7', 'label' => 'Support', 'mark' => 'webpos'],
        ];

        foreach ($items as $i => $item) {
            Achievement::query()->create([
                ...$item,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedTestimonials(): void
    {
        $quotes = [
            [
                'text' => 'They built our restaurant management system from scratch. Staff picked it up in two days — we have not looked back since.',
                'by' => 'Operations Manager',
                'company' => 'Hospitality Group',
                'initial' => 'O',
                'color' => '#f59e0b',
            ],
            [
                'text' => 'Our pharmacy needed something very specific. Bynnas understood that and delivered exactly what we asked for, on schedule.',
                'by' => 'Head of IT',
                'company' => 'Pharmacy Chain',
                'initial' => 'H',
                'color' => '#10b981',
            ],
            [
                'text' => 'Solid work, on time, and they actually pick up the phone when something breaks. That alone is worth more than any feature list.',
                'by' => 'Fleet Operations Lead',
                'company' => 'Transport Company',
                'initial' => 'F',
                'color' => '#6366f1',
            ],
        ];

        foreach ($quotes as $i => $quote) {
            Testimonial::query()->create([
                ...$quote,
                'rating' => 5,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedClientLogos(): void
    {
        ClientLogo::query()->create([
            'name' => 'AKHI TELECOM',
            'image' => 'client-akhitelecom',
            'url' => null,
            'is_published' => true,
            'sort_order' => 0,
        ]);
    }

    protected function seedBlogPosts(): void
    {
        $posts = [
            [
                'slug' => 'custom-vs-off-the-shelf',
                'featured' => true,
                'category' => 'Software Strategy',
                'title' => 'When custom software beats off-the-shelf tools',
                'excerpt' => 'Buying a packaged product is faster on day one. Building custom wins when your workflows, roles, and reporting do not fit someone else’s template.',
                'published_at' => '2026-03-18',
                'read_time' => '7 min',
                'accent' => '#7c3aed',
                'image' => null,
                'image_alt' => 'Developer writing code on a monitor',
                'body' => [
                    'Most companies start with ready-made software. That is the right move when the problem is common: accounting, email, basic CRM. The cost of a wrong custom build is high, so defaulting to a product is often smart.',
                    'Custom software becomes the better path when your process is the product. If cashiers, pharmacists, kitchen staff, or dispatchers follow rules that no generic tool models well, you end up forcing people to work around the system — or paying for endless configuration that still feels wrong.',
                    'A practical test: list the five workflows that lose money when they fail. If three or more require special screens, roles, or integrations that vendors treat as “edge cases,” you are past the fit of a standard package.',
                    'Good custom projects still borrow from products. You do not reinvent login, hosting, or payment rails. You invest where your operation is unique — floor control, batch tracking, route logic, partner portals — and keep everything else boring and proven.',
                    'At Bynnas, we recommend custom when the software must match how the team already works under pressure. Off-the-shelf is fine for support functions. Core operations deserve a system built around real roles, real receipts, and real failure modes.',
                ],
            ],
            [
                'slug' => 'system-integration-truth',
                'featured' => false,
                'category' => 'Integration',
                'title' => 'Why disconnected systems quietly tax your business',
                'excerpt' => 'POS, inventory, pharmacy, and fleet tools that do not talk create duplicate entry, conflicting reports, and slow decisions. Integration is not a luxury — it is cost control.',
                'published_at' => '2026-03-05',
                'read_time' => '6 min',
                'accent' => '#06b6d4',
                'image' => null,
                'image_alt' => 'Server room network infrastructure',
                'body' => [
                    'Every extra system that does not sync creates a hidden tax: someone retypes data, someone reconciles two spreadsheets, and someone argues about which number is “official.” That work rarely shows up as a line item, but it shows up every week.',
                    'Integration means a shared data layer — sales, stock, tickets, and users move between tools without copy-paste. APIs, webhooks, and scheduled sync are the technical pieces. The business goal is simpler: one truth for operations and management.',
                    'Start with the highest-pain handoff. For many teams that is “sale completed → stock updated → report available.” For others it is “order placed → kitchen notified → bill closed.” Fix the path that burns the most staff time first.',
                    'Security and roles matter as much as connectivity. Connecting systems without access control creates a larger blast radius. Define who can see what before you open the pipes.',
                    'Healthy integrations are monitored. If a sync fails at 2 a.m., you want an alert — not a surprise on Monday when inventory is wrong. Treat connection health like uptime: visible, owned, and tested.',
                ],
            ],
            [
                'slug' => 'cloud-deployment-checklist',
                'featured' => false,
                'category' => 'Cloud & DevOps',
                'title' => 'A practical checklist before you move software to the cloud',
                'excerpt' => 'Cloud is not “someone else’s computer” as a slogan — it is hosting, backups, access, monitoring, and a go-live plan. Miss one, and “migration” becomes downtime.',
                'published_at' => '2026-02-20',
                'read_time' => '8 min',
                'accent' => '#10b981',
                'image' => null,
                'image_alt' => 'Earth from space representing cloud infrastructure',
                'body' => [
                    'Moving to the cloud should reduce operational burden, not invent new ones. Before cutover, confirm where the application runs, how you deploy updates, and who gets paged when something fails.',
                    'Backups are not a checkbox. Define recovery point and recovery time in plain language: how much data can you afford to lose, and how long can the floor stay offline? Test a restore at least once before you trust the plan.',
                    'Identity comes next. Use clear user accounts, least-privilege roles, and a process to revoke access when staff leave. Shared passwords in a notebook are a business risk, not a temporary shortcut.',
                    'Plan the go-live like an operations event. Who trains the floor? What is the fallback if day one is rough? How do you verify that yesterday’s data landed correctly? Soft launches and parallel runs cost less than a hard switch that fails at peak hour.',
                    'After launch, monitoring closes the loop — uptime checks, error logs, and disk or database alerts. Cloud hosting without observability is just remote downtime. A tech partner should hand you a running system and a way to see that it is healthy.',
                ],
            ],
            [
                'slug' => 'software-adoption-staff',
                'featured' => false,
                'category' => 'Delivery',
                'title' => 'Software fails when staff never adopt it — how to prevent that',
                'excerpt' => 'The best architecture still fails if cashiers, pharmacists, or hosts refuse the new screens. Adoption is a delivery problem, not a training slide deck.',
                'published_at' => '2026-02-08',
                'read_time' => '6 min',
                'accent' => '#f59e0b',
                'image' => null,
                'image_alt' => 'Team collaborating around laptops in an office',
                'body' => [
                    'Projects often track features shipped and ignore whether people use them. If the counter is slower after go-live, the release failed — even if every ticket in the backlog was closed.',
                    'Adoption starts in discovery. Watch how staff work today. Design screens around their sequence, language, and stress points. Fancy UI that adds clicks during a queue will be abandoned for paper or WhatsApp within a week.',
                    'Train on the live system with real scenarios: rush hour, returns, voided tickets, expired batches, missed departures. Generic demos create false confidence. Role-based sessions create muscle memory.',
                    'Keep a short feedback loop after launch. A fixed channel for “this screen is wrong” — and a partner who fixes it fast — turns resistance into improvement. Silence after go-live is not success; it is often quiet workarounds.',
                    'Measure adoption with simple signals: login frequency by role, time to complete a sale or dispense, support tickets per week. Those numbers tell you whether the software is helping or fighting the team.',
                ],
            ],
            [
                'slug' => 'secure-business-apps',
                'featured' => false,
                'category' => 'Security',
                'title' => 'Security basics every business application should have',
                'excerpt' => 'You do not need a Fortune-500 security team to protect operational software. You do need authentication, roles, logs, and a clear response when something looks wrong.',
                'published_at' => '2026-01-28',
                'read_time' => '7 min',
                'accent' => '#6366f1',
                'image' => null,
                'image_alt' => 'Laptop displaying a secure login interface',
                'body' => [
                    'Operational software holds customer data, sales history, inventory, and sometimes regulated records. A breach or insider misuse is not only an IT issue — it is a trust and compliance issue.',
                    'Start with strong identity: unique accounts, strong passwords or SSO where possible, and multi-factor authentication for admin and remote access. Shared “manager” logins erase accountability.',
                    'Role-based access is the next layer. Cashiers should not see payroll. Junior staff should not delete audit logs. Pharmacists need different permissions than store clerks. Build roles from job reality, not from a default admin account for everyone.',
                    'Keep logs you can actually use: who logged in, who changed stock, who voided a sale, who dispensed a controlled item. Logs without retention or review are decoration. Define how long you keep them and who checks anomalies.',
                    'Finally, plan the ugly day. Who shuts down access? Who restores from backup? Who tells customers or regulators if required? A short incident playbook beats a long policy document that nobody opens under stress. Security is part of shipping software — not an add-on after launch.',
                ],
            ],
            [
                'slug' => 'apis-that-survive',
                'featured' => false,
                'category' => 'Engineering',
                'title' => 'How to design APIs your other systems can trust',
                'excerpt' => 'An API is a contract. If versioning, errors, and auth are vague, every integration becomes a fragile one-off.',
                'published_at' => '2026-01-14',
                'read_time' => '6 min',
                'accent' => '#0ea5e9',
                'image' => null,
                'image_alt' => 'Network and server infrastructure',
                'body' => [
                    'Teams often “expose an endpoint” and call it an API. That works until a second consumer appears, a field changes meaning, or an error returns HTML instead of JSON.',
                    'Treat the API as a product: stable paths, documented fields, predictable error codes, and authentication that matches how partners actually connect.',
                    'Version early. Breaking changes should be intentional and announced — not discovered when a partner’s nightly sync fails.',
                    'Idempotency and retries matter for operational systems. A double-submit on a sale or stock adjustment is expensive. Design for it before production traffic arrives.',
                    'At Bynnas we prefer clear, boring APIs that accountants and ops tools can depend on for years — not clever ones that need a specialist to decode.',
                ],
            ],
            [
                'slug' => 'tech-debt-business',
                'featured' => false,
                'category' => 'Software Strategy',
                'title' => 'Technical debt is a business decision — treat it like one',
                'excerpt' => 'Skipping tests, hard-coding rules, and delaying refactors feel cheap until every new feature costs twice as much.',
                'published_at' => '2025-12-18',
                'read_time' => '5 min',
                'accent' => '#7c3aed',
                'image' => null,
                'image_alt' => 'Code on a developer screen',
                'body' => [
                    'Technical debt is not only an engineering complaint. It shows up as slower releases, more bugs in peak season, and higher quotes for “small” changes.',
                    'Name the debt you accept. Shipping without a report export is fine if you schedule it. Shipping with shared admin passwords is not — that debt compounds into incidents.',
                    'Budget a fixed slice of each release for cleanup: schema clarity, dead feature removal, and test coverage around money and inventory paths.',
                    'Measure with lead time and defect rate, not feelings. If every sprint is firefighting, you are paying interest on debt whether you call it that or not.',
                ],
            ],
            [
                'slug' => 'choosing-software-partner',
                'featured' => false,
                'category' => 'Partnership',
                'title' => 'How to choose a software partner you will not regret',
                'excerpt' => 'Demos look the same. Ask about discovery, go-live, support, and who owns the code when the project ends.',
                'published_at' => '2025-12-02',
                'read_time' => '7 min',
                'accent' => '#ec4899',
                'image' => null,
                'image_alt' => 'Team collaborating in an office',
                'body' => [
                    'A polished slide deck does not prove delivery. Ask how they learn your workflows, who trains your staff, and what happens in the first 30 days after launch.',
                    'Clarify ownership. You should know where the source lives, how backups work, and how access is revoked when people leave — on both sides.',
                    'References from similar operations beat generic case studies. A retail POS win does not automatically mean pharmacy or fleet competence.',
                    'Price the whole relationship: build, hosting, support hours, and change requests. Cheap build with expensive silence after go-live is not cheap.',
                    'The right partner talks about failure modes as openly as features. That honesty is a better signal than a longer feature list.',
                ],
            ],
            [
                'slug' => 'data-backup-reality',
                'featured' => false,
                'category' => 'Cloud & DevOps',
                'title' => 'Backups that only exist on paper will fail you',
                'excerpt' => '“We have backups” is meaningless until you restore one under time pressure. Here is a simple standard for operational software.',
                'published_at' => '2025-11-20',
                'read_time' => '5 min',
                'accent' => '#10b981',
                'image' => null,
                'image_alt' => 'Cloud and earth view from space',
                'body' => [
                    'Backups fail quietly. Disk fills up, credentials expire, or the dump never ran. Without a restore test, you discover the problem on the worst day.',
                    'Define RPO and RTO in business words: how many hours of sales can you lose, and how long can the counter stay offline?',
                    'Store copies off the same machine. Encrypt them. Restrict who can delete them. Log every restore attempt.',
                    'Schedule a restore drill quarterly — even a small database. Document the steps so the person on call is not inventing a plan at 2 a.m.',
                ],
            ],
            [
                'slug' => 'role-based-access',
                'featured' => false,
                'category' => 'Security',
                'title' => 'Role-based access that matches how your floor works',
                'excerpt' => 'Permissions copied from a template create either chaos or frustration. Build roles from real jobs, then lock them down.',
                'published_at' => '2025-11-05',
                'read_time' => '6 min',
                'accent' => '#6366f1',
                'image' => null,
                'image_alt' => 'Person securing access on laptop and phone',
                'body' => [
                    'Default “everyone is admin” is still common in small systems. It is convenient until one account is shared, stolen, or used to void a week of sales.',
                    'Map each role to tasks: host, cashier, pharmacist, dispatcher, manager, owner. Grant only what that task needs.',
                    'Separate viewing from changing. Many people need reports; few should edit prices, stock counts, or user accounts.',
                    'Review access when people change jobs. Offboarding should be a checklist item as routine as collecting a keycard.',
                    'Good RBAC feels invisible to staff doing their job — and impossible for them to do someone else’s.',
                ],
            ],
            [
                'slug' => 'go-live-playbook',
                'featured' => false,
                'category' => 'Delivery',
                'title' => 'A go-live playbook that keeps day one calm',
                'excerpt' => 'Launch day is an operations event. Training, fallbacks, and a clear owner matter more than a ribbon-cutting demo.',
                'published_at' => '2025-10-22',
                'read_time' => '6 min',
                'accent' => '#f59e0b',
                'image' => null,
                'image_alt' => 'Team working through a software rollout',
                'body' => [
                    'Treat go-live like opening a new counter, not like finishing a coding sprint. Someone owns the floor. Someone owns the system. Someone owns communication.',
                    'Train with real scenarios before the switch. Parallel run when you can. Keep a paper or previous-system fallback for the first peak.',
                    'Freeze non-critical changes for 48 hours. Day one is for stability and listening, not feature surprise.',
                    'Schedule a same-day and next-day review: what broke, what confused staff, what to patch this week. Fast follow-up builds trust faster than a perfect first hour.',
                ],
            ],
            [
                'slug' => 'observability-basics',
                'featured' => false,
                'category' => 'Engineering',
                'title' => 'Observability basics for business software that must stay up',
                'excerpt' => 'If you only know the system is down when a customer calls, you do not have monitoring — you have hope.',
                'published_at' => '2025-10-08',
                'read_time' => '5 min',
                'accent' => '#06b6d4',
                'image' => null,
                'image_alt' => 'Server infrastructure lights',
                'body' => [
                    'Uptime checks answer “is it reachable?” Logs answer “what failed?” Metrics answer “is it getting worse?” You need all three for operational tools.',
                    'Alert on symptoms that matter: checkout errors, sync lag, disk full, certificate expiry — not on every noisy warning.',
                    'Make alerts actionable. A ping that says “API 500” should include which service, since when, and a first step.',
                    'Share a simple status view with operations leads. Transparency beats surprise when something wobbles during lunch rush.',
                ],
            ],
        ];

        foreach ($posts as $i => $post) {
            BlogPost::query()->create([
                ...$post,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedNavItems(): void
    {
        $items = [
            ['label' => 'What We Do', 'href' => '#what-we-do', 'is_dropdown' => false],
            ['label' => 'Process', 'href' => '#process', 'is_dropdown' => false],
            ['label' => 'Products', 'href' => '#suite', 'is_dropdown' => true],
            ['label' => 'Achievements', 'href' => '#achievements', 'is_dropdown' => false],
            ['label' => 'Clients', 'href' => '#clients', 'is_dropdown' => false],
            ['label' => 'Blog', 'href' => '#/blog', 'is_dropdown' => false],
            ['label' => 'Contact', 'href' => '#contact', 'is_dropdown' => false],
        ];

        foreach ($items as $i => $item) {
            NavItem::query()->create([
                ...$item,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedFooterLinks(): void
    {
        $links = [
            ['column' => 'Solutions', 'label' => 'Custom Software', 'href' => '#what-we-do'],
            ['column' => 'Solutions', 'label' => 'System Integration', 'href' => '#what-we-do'],
            ['column' => 'Solutions', 'label' => 'Cloud Deployment', 'href' => '#what-we-do'],
            ['column' => 'Solutions', 'label' => 'Support & Training', 'href' => '#what-we-do'],
            ['column' => 'Products', 'label' => 'Restora', 'href' => '#/products/restors'],
            ['column' => 'Products', 'label' => 'Webpos', 'href' => '#/products/webpos'],
            ['column' => 'Products', 'label' => 'Bynnas Port', 'href' => '#/products/port'],
            ['column' => 'Products', 'label' => 'Bynnas Pharma', 'href' => '#/products/pharma'],
            ['column' => 'Company', 'label' => 'Process', 'href' => '#process'],
            ['column' => 'Company', 'label' => 'Achievements', 'href' => '#achievements'],
            ['column' => 'Company', 'label' => 'Clients', 'href' => '#clients'],
            ['column' => 'Company', 'label' => 'Blog', 'href' => '#/blog'],
            ['column' => 'Contact', 'label' => 'bynnasit@gmail.com', 'href' => 'mailto:bynnasit@gmail.com'],
            ['column' => 'Contact', 'label' => '01781165054', 'href' => 'tel:+8801781165054'],
            ['column' => 'Contact', 'label' => 'bynnas.com', 'href' => 'https://bynnas.com'],
        ];

        foreach ($links as $i => $link) {
            FooterLink::query()->create([
                ...$link,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedSocialLinks(): void
    {
        $links = [
            ['label' => 'LinkedIn', 'href' => 'https://linkedin.com'],
            ['label' => 'Facebook', 'href' => 'https://facebook.com'],
            ['label' => 'Twitter', 'href' => 'https://x.com'],
        ];

        foreach ($links as $i => $link) {
            SocialLink::query()->create([
                ...$link,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }
    }
}
