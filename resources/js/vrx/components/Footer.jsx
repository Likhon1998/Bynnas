import { useSiteData } from '../site/SiteContext.jsx';

const COLUMN_LABELS = {
    'Our Solutions': 'Products',
    Products: 'Products',
    Solutions: 'Solutions',
    Company: 'Company',
    Contact: 'Contact',
};

const DEFAULT_COLUMNS = [
    [
        'Solutions',
        [
            { href: '#what-we-do', label: 'Custom Software' },
            { href: '#what-we-do', label: 'System Integration' },
            { href: '#what-we-do', label: 'Cloud Deployment' },
            { href: '#what-we-do', label: 'Support & Training' },
        ],
    ],
    [
        'Products',
        [
            { href: 'https://hospital.bynnas.com/', label: 'Hospital' },
            { href: 'https://online.bynnas.com/', label: 'Online' },
            { href: 'https://trade.bynnas.com/', label: 'Trade' },
            { href: 'https://audit.bynnas.com/', label: 'Audit' },
            { href: 'https://restora.bynnas.com/', label: 'Restora' },
            { href: 'https://veenso.com/', label: 'Veenso' },
        ],
    ],
    [
        'Company',
        [
            { href: '#about', label: 'Who We Are' },
            { href: '#process', label: 'Process' },
            { href: '#clients', label: 'Clients' },
            { href: '#/blog', label: 'Blog' },
            { href: '#contact', label: 'Contact' },
        ],
    ],
];

const DEFAULT_SOCIAL = [];

function isUsableSocial(href) {
    if (!href) return false;
    try {
        const url = new URL(href);
        const host = url.hostname.replace(/^www\./, '');
        const path = url.pathname.replace(/\/+$/, '');
        // Hide bare network homepages — they look unfinished.
        if (['linkedin.com', 'facebook.com', 'x.com', 'twitter.com', 'instagram.com'].includes(host) && !path) {
            return false;
        }
        return true;
    } catch {
        return false;
    }
}

function columnHeading(raw) {
    return COLUMN_LABELS[raw] || raw;
}

function normalizeColumns(footerLinks) {
    const preferredOrder = ['Solutions', 'Products', 'Company'];
    const fromCms = Object.entries(footerLinks || {})
        .filter(([heading]) => columnHeading(heading) !== 'Contact')
        .map(([heading, links]) => [columnHeading(heading), links || []])
        .filter(([, links]) => links.length > 0)
        .sort(([a], [b]) => {
            const ai = preferredOrder.indexOf(a);
            const bi = preferredOrder.indexOf(b);
            return (ai === -1 ? 99 : ai) - (bi === -1 ? 99 : bi);
        });

    if (!fromCms.length) return DEFAULT_COLUMNS;

    const present = new Set(fromCms.map(([heading]) => heading));
    const merged = [...fromCms];
    DEFAULT_COLUMNS.forEach(([heading, links]) => {
        if (!present.has(heading)) merged.push([heading, links]);
    });

    return merged.sort(([a], [b]) => {
        const ai = preferredOrder.indexOf(a);
        const bi = preferredOrder.indexOf(b);
        return (ai === -1 ? 99 : ai) - (bi === -1 ? 99 : bi);
    });
}

export default function Footer() {
    const site = useSiteData();
    const brand = site.brand || {};
    const contact = site.contact || {};
    const social = (site.socialLinks?.length ? site.socialLinks : DEFAULT_SOCIAL).filter((item) =>
        isUsableSocial(item.href),
    );
    const columns = normalizeColumns(site.footerLinks);

    const contactItems = [
        contact.email && { href: `mailto:${contact.email}`, label: contact.email },
        contact.phone && {
            href: `tel:${String(contact.phone).replace(/^0/, '+880')}`,
            label: contact.phone,
        },
        contact.website && {
            href: contact.website,
            label: String(contact.website).replace(/^https?:\/\//, ''),
        },
    ].filter(Boolean);

    const contactFallback = contactItems.length
        ? contactItems
        : [
            { href: 'mailto:bynnasit@gmail.com', label: 'bynnasit@gmail.com' },
            { href: 'tel:+8801781165054', label: '01781165054' },
            { href: 'https://bynnas.com', label: 'bynnas.com' },
        ];

    return (
        <footer className="footer">
            <div className="footer__inner">
                <div className="footer__brand">
                    <p className="footer__word">
                        <img
                            className="footer__logo"
                            src="/images/bynnas-mark.png?v=3"
                            alt=""
                            width="48"
                            height="48"
                        />
                        <span className="footer__wordmark">
                            <strong>Bynnas</strong>
                            <em>IT Solution</em>
                        </span>
                    </p>
                    <p className="footer__web">
                        {brand.tagline
                            || 'Operational software for healthcare, commerce, sales, audit, hospitality, and brands — designed, delivered, and supported in production.'}
                    </p>
                </div>

                <div className="footer__links">
                    {columns.map(([heading, links]) => (
                        <div className="footer__col" key={heading}>
                            <h3>{heading}</h3>
                            {(links || []).map((link) => (
                                <a key={`${link.href}-${link.label}`} href={link.href}>
                                    {link.label}
                                </a>
                            ))}
                        </div>
                    ))}

                    <div className="footer__col footer__col--contact">
                        <h3>Contact</h3>
                        {contactFallback.map((item) => (
                            <a key={item.href} href={item.href}>{item.label}</a>
                        ))}
                    </div>
                </div>

                <div className="footer__bottom">
                    <p className="footer__copy">
                        © {new Date().getFullYear()} {contact.copyright || 'BYNNAS IT SOLUTIONS'}
                    </p>
                    {social.length > 0 ? (
                        <ul className="footer__social">
                            {social.map((item) => (
                                <li key={item.href}>
                                    <a href={item.href} target="_blank" rel="noopener noreferrer" aria-label={item.label}>
                                        {item.label}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    ) : null}
                </div>
            </div>
        </footer>
    );
}
