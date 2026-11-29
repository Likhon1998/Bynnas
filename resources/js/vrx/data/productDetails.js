/** Rich narrative layers for product detail pages (frontend enrichment). */
export const productDetails = {
    hospital: {
        scene:
            'From the waiting room to the ward board, Hospital keeps the next patient, next doctor, and next available slot in one place — so care does not wait on a phone call.',
        audience: [
            { title: 'Clinic front desks', text: 'Book, reschedule, and guide visitors without juggling notebooks and WhatsApp threads.' },
            { title: 'Doctors & departments', text: 'See schedules, services, and patient flow without chasing paper lists.' },
            { title: 'Hospital admins', text: 'Keep hours, emergency contacts, and multi-location presence consistent online.' },
        ],
        journey: [
            { title: 'Patient finds care', text: 'Browse doctors, departments, and services from a clear public site.' },
            { title: 'Books a visit', text: 'Pick a slot online instead of calling during peak hours.' },
            { title: 'Staff stay ready', text: 'Front desk and clinics share the same appointments and guidance.' },
            { title: 'Care continues', text: 'Emergency desk, visitor info, and hours stay visible after hours.' },
        ],
        outcomes: [
            { value: '1', label: 'shared schedule', hint: 'across desk and clinics' },
            { value: '0', label: 'phone tag', hint: 'for routine bookings' },
            { value: '24/7', label: 'patient guidance', hint: 'hours, maps, emergency' },
        ],
        fit: [
            'Multi-doctor clinics and hospitals',
            'Teams tired of appointment phone queues',
            'Locations that need a trustworthy public presence',
            'Operations that want one system after go-live',
        ],
    },
    online: {
        scene:
            'Online turns a brand into a store that feels intentional — collections, deals, and delivery cues that shoppers trust, not a generic template with your logo pasted on.',
        audience: [
            { title: 'Retail brands', text: 'Present products and campaigns with the same polish as the physical brand.' },
            { title: 'Ecommerce managers', text: 'Catalog, deals, and order tracking stay in one operational flow.' },
            { title: 'Customers', text: 'Search, wishlist, and follow delivery without guessing what happens next.' },
        ],
        journey: [
            { title: 'Discover', text: 'Categories, brands, and search surface the right product fast.' },
            { title: 'Decide', text: 'Clear product pages, deals, and wishlist keep intent warm.' },
            { title: 'Checkout', text: 'Cart and order flows move shoppers from browse to buy.' },
            { title: 'Deliver', text: 'Tracking and fulfillment cues match local retail expectations.' },
        ],
        outcomes: [
            { value: 'Brand', label: 'first storefront', hint: 'not a generic theme' },
            { value: 'Cart', label: 'to door', hint: 'tracking included' },
            { value: 'Local', label: 'retail ready', hint: 'BD-friendly flows' },
        ],
        fit: [
            'Growing D2C and lifestyle brands',
            'Teams running promos and catalog updates weekly',
            'Stores that need Bangla-friendly shopping paths',
            'Brands that want storytelling and conversion together',
        ],
    },
    trade: {
        scene:
            'Trade is the quiet system behind wholesale — partners see the right prices, orders get reviewed, and invoices match what left the warehouse.',
        audience: [
            { title: 'Wholesale teams', text: 'Price lists, partner accounts, and approvals without spreadsheet chaos.' },
            { title: 'Warehouse & packing', text: 'Know what is approved, packed, and out for delivery.' },
            { title: 'Retail partners', text: 'Order with confidence and receive invoices that match shipments.' },
        ],
        journey: [
            { title: 'Partner logs in', text: 'Approved retailers see their pricing and product terms.' },
            { title: 'Order submitted', text: 'Requests enter a review path your sales team controls.' },
            { title: 'Warehouse moves', text: 'Packing and delivery status stay tied to the same order.' },
            { title: 'Invoice closes', text: 'Online invoices keep shops and your desk aligned.' },
        ],
        outcomes: [
            { value: 'B2B', label: 'pricing truth', hint: 'per partner' },
            { value: '1', label: 'order thread', hint: 'request → delivery' },
            { value: 'Live', label: 'invoice trail', hint: 'for every shipment' },
        ],
        fit: [
            'Distributors serving retail shops',
            'Sales teams managing partner accounts',
            'Warehouses that need status everyone trusts',
            'Operations replacing WhatsApp wholesale orders',
        ],
    },
    audit: {
        scene:
            'Audit turns field work into leadership visibility — branch risk ranked, visits planned, checklists completed, and every finding stored where reviewers can prove it.',
        audience: [
            { title: 'Super admins', text: 'See annual plans, KPI coverage, and branch risk in one console.' },
            { title: 'Field auditors', text: 'Work from assigned visits, checklists, and clear report paths.' },
            { title: 'Review panels', text: 'Assign reviewers and keep evidence attached to every finding.' },
        ],
        journey: [
            { title: 'Plan the year', text: 'Annual and monthly plans set where auditors must go.' },
            { title: 'Rank the risk', text: 'Significant to low-risk branches stay visible and prioritized.' },
            { title: 'Visit & capture', text: 'Checklists and logs turn field time into structured proof.' },
            { title: 'Review & store', text: 'Reports land in a panel leadership can actually use.' },
        ],
        outcomes: [
            { value: 'Risk', label: 'ranked branches', hint: 'where to go first' },
            { value: 'KPI', label: 'coverage view', hint: 'for leadership' },
            { value: 'Proof', label: 'on every visit', hint: 'checklists + reports' },
        ],
        fit: [
            'NGO and multi-branch audit programs',
            'Teams running monthly field visits',
            'Leadership that needs risk and KPI clarity',
            'Operations that cannot lose findings in email',
        ],
    },
    restora: {
        scene:
            'Restora is the online dining room — menus that look as good as the plate, reservations that fill tables, and catering paths that keep the brand working between services.',
        audience: [
            { title: 'Restaurant owners', text: 'Present the brand with hospitality polish, not a leftover website.' },
            { title: 'Front-of-house teams', text: 'Reservations arrive ready for the floor to prepare.' },
            { title: 'Guests', text: 'Browse menus, book tables, and inquire about catering in one flow.' },
        ],
        journey: [
            { title: 'Guest arrives online', text: 'Story, hours, and atmosphere set the tone instantly.' },
            { title: 'Explores the menu', text: 'Dishes are presented with the quality of the dining room.' },
            { title: 'Books a table', text: 'Reservation flows convert interest into a reserved seat.' },
            { title: 'Asks about catering', text: 'Events and contact paths keep revenue going off-peak.' },
        ],
        outcomes: [
            { value: 'Book', label: 'ready tables', hint: 'from the site' },
            { value: 'Menu', label: 'as storytelling', hint: 'not a PDF dump' },
            { value: 'Brand', label: 'between services', hint: 'catering + content' },
        ],
        fit: [
            'Fine dining and signature restaurants',
            'Teams taking online reservations seriously',
            'Brands that need catering inquiry paths',
            'Hospitality groups wanting a mobile-first presence',
        ],
    },
    veenso: {
        scene:
            'Veenso is a conversion portfolio — proof up front, services in a clear funnel, and a strategy call CTA that turns browsers into booked conversations.',
        audience: [
            { title: 'Agencies & freelancers', text: 'Show capability without rebuilding the site every time the offer changes.' },
            { title: 'Growth marketers', text: 'Case studies, metrics, and CTAs sit in one intentional funnel.' },
            { title: 'Prospects', text: 'Understand the work, trust the proof, then book a call.' },
        ],
        journey: [
            { title: 'Land on proof', text: 'Portfolio and metrics make capability obvious in seconds.' },
            { title: 'Scan services', text: 'SEO, web, brand, and marketing sit in a clean offer map.' },
            { title: 'Read the work', text: 'Case studies and blog deepen trust without clutter.' },
            { title: 'Book the call', text: 'Strategy CTA closes the loop from interest to conversation.' },
        ],
        outcomes: [
            { value: 'Proof', label: 'first impression', hint: 'portfolio + metrics' },
            { value: '1', label: 'clear funnel', hint: 'services → call' },
            { value: 'Premium', label: 'personal brand', hint: 'production polish' },
        ],
        fit: [
            'Consultants and creative agencies',
            'Professionals selling strategy-led services',
            'Teams that need case-study proof online',
            'Brands that want dark, premium presentation',
        ],
    },
};

export function getProductDetails(id) {
    return productDetails[id] || null;
}
