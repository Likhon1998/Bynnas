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
                'tagline' => 'Operational software for retail, hospitality, pharmacy, and transport — designed, delivered, and supported for production.',
                'story_title' => 'We design, deliver, and support software that keeps operations running.',
                'story_lead' => 'Bynnas partners with growing organizations to build production systems around real workflows — then remains accountable after go-live.',
            ],
            'seo' => [
                'title' => 'Bynnas — IT Solutions',
                'description' => 'Bynnas designs and delivers production software for retail, hospitality, pharmacy, and transport operations.',
            ],
            'hero' => [
                'title' => 'Software that strengthens your',
                'line_one' => 'Software that',
                'line_two' => 'strengthens your',
                'title_highlight' => 'Business Operations',
                'description' => 'Designed, delivered, and supported for production environments.',
                'primary_label' => 'Work with us',
                'primary_href' => '#suite',
                'ghost_label' => 'Contact us',
                'ghost_href' => '#contact',
                'pillars' => [
                    [
                        'title' => 'Aligned to your workflow',
                        'text' => 'Systems shaped around how your teams operate under real pressure.',
                    ],
                    [
                        'title' => 'Stable in production',
                        'text' => 'Engineered, tested, and proven in live operating environments.',
                    ],
                    [
                        'title' => 'Accountable after launch',
                        'text' => 'Training, support, and continuous improvement beyond go-live.',
                    ],
                ],
            ],
            'suite' => [
                'title' => 'Dedicated Products',
                'subtitle' => 'Hospital, Online, Trade, Audit, Restora, and Veenso — live platforms in production.',
            ],
            'services' => [
                'kicker' => 'What we do',
                'title' => 'Software that fits the way your team already works.',
                'subtitle' => 'We research the workflow, design clear screens, build reliable software, and stay with you after go-live.',
            ],
            'process' => [
                'kicker' => 'Delivery method',
                'title' => 'A clear path from discovery to support.',
                'description' => 'Transparent stages, defined ownership, and predictable delivery from first conversation through ongoing care.',
            ],
            'mission' => [
                'title' => 'Let’s discuss your next system.',
                'description' => 'Share your operational priorities. We will outline a practical path from requirements to production.',
                'cta_label' => 'Contact us',
                'cta_href' => '#contact',
                'metrics' => [
                    ['value' => '24/7', 'label' => 'Support availability'],
                    ['value' => '98.6%', 'label' => 'Platform uptime (30-day)'],
                    ['value' => '12,500+', 'label' => 'Users on our systems'],
                    ['value' => '6', 'label' => 'Products in production'],
                ],
            ],
            'clients' => [
                'kicker' => 'Client stories',
                'title' => 'Trusted by teams who depend on their systems',
                'subtitle' => 'Teams across retail, hospitality, healthcare, and field sales run on software we design and support.',
                'logos_label' => 'Selected clients',
            ],
            'blog' => [
                'kicker' => 'Insights',
                'title' => 'Notes from delivery',
                'subtitle' => 'Practical guidance on software, integration, cloud, and operational technology.',
                'index_title' => 'All articles',
                'index_intro' => 'Guidance on custom software, integration, cloud, security, and delivery for teams that rely on their systems every day.',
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
                'slug' => 'hospital',
                'title' => 'Bynnas Hospital',
                'short_name' => 'Hospital',
                'kicker' => 'Healthcare',
                'industry' => 'Healthcare',
                'text' => 'Patients, doctors, appointments, billing, and clinic workflows in one hospital platform.',
                'lead' => 'Named consultants, clear next steps, and appointment booking that keeps the floor moving.',
                'hook' => 'Care you can count on.',
                'cta_label' => 'Visit Hospital',
                'win' => 'Patients book visits online while staff manage departments, schedules, and care from one system.',
                'accent' => '#0ea5e9',
                'icon' => 'hospital',
                'face' => 'ops',
                'url' => 'https://hospital.bynnas.com/',
                'featured' => true,
                'sections' => [
                    ['title' => 'Appointments that stick', 'text' => 'Patients book visits, pick services, and find doctors without phone tag.'],
                    ['title' => 'Departments in sync', 'text' => 'Clinical teams, billing, and front desk share the same schedules and patient records.'],
                    ['title' => 'Always-on care desk', 'text' => 'Emergency contacts, clinic hours, and visitor guidance stay visible where patients need them.'],
                ],
                'points' => ['Doctor directory', 'Appointment booking', 'Departments & services', 'Patient guidance', 'Clinic schedules', 'Emergency desk', 'Visitor information', 'Multi-location ready'],
            ],
            [
                'slug' => 'online',
                'title' => 'Bynnas Online',
                'short_name' => 'Online',
                'kicker' => 'E-commerce',
                'industry' => 'E-commerce',
                'text' => 'Online storefronts for brands like Hiramoni — catalog, cart, delivery, and order tracking.',
                'lead' => 'Browse collections, order online, and deliver to the door with a storefront built for real retail brands.',
                'hook' => 'Sell online without losing the brand feel.',
                'cta_label' => 'Visit Online',
                'win' => 'Shoppers find products fast while you manage catalog, deals, brands, and fulfillment in one place.',
                'accent' => '#f97316',
                'icon' => 'online',
                'face' => 'webpos',
                'url' => 'https://online.bynnas.com/',
                'featured' => false,
                'sections' => [
                    ['title' => 'Brand-ready storefront', 'text' => 'Beautiful product pages, categories, and campaigns that match how your brand actually sells.'],
                    ['title' => 'Checkout that converts', 'text' => 'Cart, wishlist, deals, and order tracking keep customers moving from browse to buy.'],
                    ['title' => 'Built for Bangladesh retail', 'text' => 'Local delivery expectations, Bangla-friendly flows, and brand storytelling in one commerce stack.'],
                ],
                'points' => ['Product catalog', 'Categories & brands', 'Cart & wishlist', 'Order tracking', 'Deals & promos', 'Search & filters', 'Delivery workflows', 'Brand storytelling'],
            ],
            [
                'slug' => 'trade',
                'title' => 'Bynnas Trade',
                'short_name' => 'Trade',
                'kicker' => 'B2B Sales',
                'industry' => 'B2B Sales',
                'text' => 'B2B wholesale automation — partner pricing, reviewed orders, and online invoices for retail shops.',
                'lead' => 'Import, store, and deliver to approved partners with a sales team that works from one system.',
                'hook' => 'Reliable wholesale supply for retail partners.',
                'cta_label' => 'Visit Trade',
                'win' => 'Partners order with clear pricing while your warehouse and sales team track every approved shipment.',
                'accent' => '#6366f1',
                'icon' => 'trade',
                'face' => 'pos',
                'url' => 'https://trade.bynnas.com/',
                'featured' => false,
                'sections' => [
                    ['title' => 'Partner pricing', 'text' => 'Approved retailers see the right prices, products, and terms.'],
                    ['title' => 'Order review flow', 'text' => 'Orders move from request to packed to out-for-delivery with status everyone can trust.'],
                    ['title' => 'Invoices that match reality', 'text' => 'Online invoices and delivery status keep shop owners and your sales desk aligned.'],
                ],
                'points' => ['Partner portal', 'Wholesale pricing', 'Order approval', 'Warehouse packing', 'Delivery status', 'Online invoices', 'Sales team tools', 'Retailer onboarding'],
            ],
            [
                'slug' => 'audit',
                'title' => 'Bynnas Audit',
                'short_name' => 'Audit',
                'kicker' => 'Audit & NGO',
                'industry' => 'Audit & NGO',
                'text' => 'Audit plans, branch risk, monthly visits, KPIs, and review panels for serious field operations.',
                'lead' => 'Super-admin clarity across annual plans, shakha risk, checklists, and report storage.',
                'hook' => 'Plan, visit, review — with proof.',
                'cta_label' => 'Visit Audit',
                'win' => 'Leadership sees branch risk and KPI coverage while auditors work from one accountable plan.',
                'accent' => '#2563eb',
                'icon' => 'audit',
                'face' => 'core',
                'url' => 'https://audit.bynnas.com/',
                'featured' => false,
                'sections' => [
                    ['title' => 'Risk that is visible', 'text' => 'Significant, high, medium, and low risk branches stay ranked so teams know where to go first.'],
                    ['title' => 'Plans that drive visits', 'text' => 'Annual and monthly audit plans connect calendars, auditors, and field work.'],
                    ['title' => 'Reviews with evidence', 'text' => 'Reports, checklists, and reviewer assignment keep every finding traceable.'],
                ],
                'points' => ['Annual audit plan', 'Branch risk scoring', 'Monthly visit tracking', 'KPI coverage', 'Checklists', 'Review panel', 'Report storage', 'Auditor logs'],
            ],
            [
                'slug' => 'restora',
                'title' => 'Bynnas Restora',
                'short_name' => 'Restora',
                'kicker' => 'Hospitality',
                'industry' => 'Hospitality',
                'text' => 'Restaurant management for menus, reservations, catering, and guest experience.',
                'lead' => 'Fine dining presence online with booking, menu discovery, and floor-ready hospitality tools.',
                'hook' => 'Good food. Great moments.',
                'cta_label' => 'Visit Restora',
                'win' => 'Guests book tables and explore menus while your team keeps service polished and consistent.',
                'accent' => '#c59d3f',
                'icon' => 'restora',
                'face' => 'restora',
                'url' => 'https://restora.bynnas.com/',
                'featured' => false,
                'sections' => [
                    ['title' => 'Reservations that convert', 'text' => 'Book-a-table flows make it easy for guests to reserve — and easy for staff to prepare.'],
                    ['title' => 'Menu storytelling', 'text' => 'Present dishes with the same quality guests expect in the dining room.'],
                    ['title' => 'Hospitality beyond dinner', 'text' => 'Catering, blog, and contact paths keep your restaurant brand working between services.'],
                ],
                'points' => ['Table booking', 'Digital menu', 'Catering inquiries', 'Guest favorites', 'Open hours', 'Brand storytelling', 'Contact & location', 'Mobile-ready dining site'],
            ],
            [
                'slug' => 'veenso',
                'title' => 'Veenso',
                'short_name' => 'Veenso',
                'kicker' => 'Portfolio',
                'industry' => 'Portfolio',
                'text' => 'A dynamic personal portfolio and growth site for services, case studies, and conversion.',
                'lead' => 'Full-funnel presentation for agencies and professionals — portfolio, proof, and booked strategy calls.',
                'hook' => 'Show the work. Book the call.',
                'cta_label' => 'Visit Veenso',
                'win' => 'Visitors see services, results, and portfolio proof, then book a strategy conversation in one flow.',
                'accent' => '#8b5cf6',
                'icon' => 'veenso',
                'face' => 'ai',
                'url' => 'https://veenso.com/',
                'featured' => false,
                'sections' => [
                    ['title' => 'Proof first', 'text' => 'Case studies, portfolio, and growth metrics make capability obvious in seconds.'],
                    ['title' => 'Services that convert', 'text' => 'SEO, marketing, web, and brand offerings sit in one clear funnel toward a booked call.'],
                    ['title' => 'Personal brand, production polish', 'text' => 'Dark, premium presentation that feels custom — without rebuilding from scratch every year.'],
                ],
                'points' => ['Dynamic portfolio', 'Case studies', 'Service pages', 'Growth metrics', 'Strategy call CTA', 'Blog & FAQ', 'Brand presentation', 'Mobile-first layout'],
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
            ['n' => '01', 'title' => 'Discover', 'text' => 'We study your workflows, constraints, and success criteria with the people who do the work.'],
            ['n' => '02', 'title' => 'Architect', 'text' => 'We define screens, roles, data models, and integrations before development begins.'],
            ['n' => '03', 'title' => 'Build', 'text' => 'Engineering proceeds with structured reviews so delivery stays aligned with your operation.'],
            ['n' => '04', 'title' => 'Deploy', 'text' => 'We prepare hosting, migrate data, and manage go-live with a clear cutover plan.'],
            ['n' => '05', 'title' => 'Enable', 'text' => 'Teams are trained on the live system with role-based scenarios, not generic demos.'],
            ['n' => '06', 'title' => 'Support', 'text' => 'Updates, monitoring, and responsive assistance continue after launch.'],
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
        // Client logos are managed in admin — no default logos seeded.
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
            ['label' => 'Who We Are', 'href' => '#about', 'is_dropdown' => false],
            ['label' => 'Process', 'href' => '#process', 'is_dropdown' => false],
            ['label' => 'Our Solutions', 'href' => '#suite', 'is_dropdown' => true],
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
            ['column' => 'Our Solutions', 'label' => 'Hospital', 'href' => 'https://hospital.bynnas.com/'],
            ['column' => 'Our Solutions', 'label' => 'Online', 'href' => 'https://online.bynnas.com/'],
            ['column' => 'Our Solutions', 'label' => 'Trade', 'href' => 'https://trade.bynnas.com/'],
            ['column' => 'Our Solutions', 'label' => 'Audit', 'href' => 'https://audit.bynnas.com/'],
            ['column' => 'Our Solutions', 'label' => 'Restora', 'href' => 'https://restora.bynnas.com/'],
            ['column' => 'Our Solutions', 'label' => 'Veenso', 'href' => 'https://veenso.com/'],
            ['column' => 'Company', 'label' => 'Process', 'href' => '#process'],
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
