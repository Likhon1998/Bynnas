import { useSiteData } from '../site/SiteContext.jsx';

export default function Footer() {
    const site = useSiteData();
    const brand = site.brand || {};
    const contact = site.contact || {};
    const footerLinks = site.footerLinks || {};
    const social = site.socialLinks || [];
    const columns = Object.keys(footerLinks).length
        ? Object.entries(footerLinks)
        : [
            ['Solutions', []],
            ['Products', []],
            ['Company', []],
        ];

    return (
        <footer id="contact" className="footer">
            <div className="footer__inner">
                <div className="footer__brand">
                    <p className="footer__word">
                        <img src="/images/bynnas-logo.png" alt="" width="36" height="36" />
                        <span>{brand.name || 'BYNNAS'}</span>
                    </p>
                    <p className="footer__web">
                        {brand.tagline || 'Bynnas IT Solutions provides operational software for retail, hospitality, pharmacy, and transport organizations.'}
                    </p>
                </div>
                <div className="footer__links">
                    {columns.map(([heading, links]) => (
                        <div className="footer__col" key={heading}>
                            <h3>{heading}</h3>
                            {(links || []).map((link) => (
                                <a key={`${link.href}-${link.label}`} href={link.href}>{link.label}</a>
                            ))}
                        </div>
                    ))}
                    <div className="footer__col">
                        <h3>Contact</h3>
                        {contact.email && (
                            <a className="footer__mail" href={`mailto:${contact.email}`}>{contact.email}</a>
                        )}
                        {contact.phone && (
                            <a className="footer__phone" href={`tel:${String(contact.phone).replace(/^0/, '+880')}`}>
                                {contact.phone}
                            </a>
                        )}
                        {contact.website && (
                            <a href={contact.website}>{contact.website.replace(/^https?:\/\//, '')}</a>
                        )}
                    </div>
                </div>
                <div className="footer__bottom">
                    <p className="footer__copy">
                        © {new Date().getFullYear()} {contact.copyright || 'BYNNAS IT SOLUTIONS'}
                    </p>
                    <ul className="footer__social">
                        {social.map((item) => (
                            <li key={item.href}>
                                <a href={item.href} aria-label={item.label}>{item.label}</a>
                            </li>
                        ))}
                    </ul>
                </div>
            </div>
        </footer>
    );
}
