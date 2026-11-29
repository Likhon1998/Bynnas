import { useSiteData } from '../site/SiteContext.jsx';

const COLUMN_LABELS = {
    'Our Solutions': 'Products',
    Products: 'Products',
    Solutions: 'Solutions',
    Company: 'Company',
    Contact: 'Contact',
};

function columnHeading(raw) {
    return COLUMN_LABELS[raw] || raw;
}

export default function Footer() {
    const site = useSiteData();
    const brand = site.brand || {};
    const contact = site.contact || {};
    const footerLinks = site.footerLinks || {};
    const social = site.socialLinks || [];

    const preferredOrder = ['Solutions', 'Products', 'Company'];
    const columns = Object.keys(footerLinks).length
        ? Object.entries(footerLinks)
            .filter(([heading]) => columnHeading(heading) !== 'Contact')
            .map(([heading, links]) => [columnHeading(heading), links || []])
            .sort(([a], [b]) => {
                const ai = preferredOrder.indexOf(a);
                const bi = preferredOrder.indexOf(b);
                return (ai === -1 ? 99 : ai) - (bi === -1 ? 99 : bi);
            })
        : [
            ['Solutions', []],
            ['Products', []],
            ['Company', []],
        ];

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

    return (
        <footer className="footer">
            <div className="footer__inner">
                <div className="footer__brand">
                    <p className="footer__word">
                        <img
                            className="footer__logo"
                            src="/images/bynnas-logo.png?v=12"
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

                    {(contactItems.length > 0) && (
                        <div className="footer__col footer__col--contact">
                            <h3>Contact</h3>
                            {contactItems.map((item) => (
                                <a key={item.href} href={item.href}>{item.label}</a>
                            ))}
                        </div>
                    )}
                </div>

                <div className="footer__bottom">
                    <p className="footer__copy">
                        © {new Date().getFullYear()} {contact.copyright || 'BYNNAS IT SOLUTIONS'}
                    </p>
                    {social.length > 0 && (
                        <ul className="footer__social">
                            {social.map((item) => (
                                <li key={item.href}>
                                    <a href={item.href} aria-label={item.label}>{item.label}</a>
                                </li>
                            ))}
                        </ul>
                    )}
                </div>
            </div>
        </footer>
    );
}
