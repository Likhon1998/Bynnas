import { useSiteData } from '../site/SiteContext.jsx';
import logoAt from '../assets/images/clients/at-tech.png';
import logoMg from '../assets/images/clients/mg.png';
import logoAnchor from '../assets/images/clients/anchor.png';
import logoBloom from '../assets/images/clients/bloom.png';
import logoVeenso from '../assets/images/clients/veenso.png';

const realClients = [
    { name: 'Akhi Telecom', image: logoAt, href: 'https://akhitelecom.com.bd' },
    { name: 'Maks Gadget', image: logoMg, href: 'https://maksgadget.com' },
    { name: 'Maks Trade', image: logoAnchor, href: 'https://trade.maksgadget.com', light: true },
    { name: 'Hiramoni', image: logoBloom, href: 'https://hiramoni.com' },
    { name: 'Veenso', image: logoVeenso },
];

function BrandTile({ brand }) {
    const className = `our-clients__tile${brand.light ? ' our-clients__tile--light' : ''}`;
    const img = <img src={brand.image} alt={brand.name} loading="lazy" decoding="async" fetchpriority="low" />;

    if (brand.href) {
        return (
            <a
                className={className}
                href={brand.href}
                target="_blank"
                rel="noopener noreferrer"
                title={brand.name}
                aria-label={`Visit ${brand.name}`}
            >
                {img}
            </a>
        );
    }

    return (
        <div className={className} aria-label={brand.name}>
            {img}
        </div>
    );
}

function MarqueeRow({ brands, direction }) {
    const loop = [...brands, ...brands, ...brands, ...brands];

    return (
        <div className={`our-clients__row our-clients__row--${direction}`}>
            <div className="our-clients__track">
                {loop.map((brand, index) => (
                    <BrandTile key={`${brand.name}-${index}`} brand={brand} />
                ))}
            </div>
        </div>
    );
}

export default function Achievements() {
    const site = useSiteData();
    const clients = site.clients || {};

    const fromCms = (site.clientLogos || [])
        .map((logo) => ({
            name: logo.name || 'Client',
            image: logo.image || null,
            href: logo.url || logo.href || null,
            light: Boolean(logo.light),
        }))
        .filter((logo) => logo.image);

    const brands = fromCms.length ? fromCms : realClients;

    const rows = [
        brands,
        [...brands].reverse(),
        [...brands.slice(2), ...brands.slice(0, 2)],
    ];
    const directions = ['rtl', 'ltr', 'rtl'];

    return (
        <section id="clients" className="our-clients" aria-labelledby="our-clients-title">
            <div className="our-clients__shell">
                <div className="our-clients__copy">
                    <h2 id="our-clients-title">
                        <span>Clients</span> that trust our systems
                    </h2>
                    <p>
                        {clients.subtitle
                            || 'Teams across retail, hospitality, healthcare, and field sales run on software we design and support.'}
                    </p>
                    <div className="our-clients__actions">
                        <a className="our-clients__cta" href="#contact">
                            Contact Us
                        </a>
                        <a className="our-clients__cta our-clients__cta--demo" href="#contact">
                            Contact for demo
                        </a>
                    </div>
                </div>

                <div className="our-clients__marquees">
                    {rows.map((row, index) => (
                        <MarqueeRow
                            key={`row-${index}`}
                            brands={row}
                            direction={directions[index]}
                        />
                    ))}
                </div>
            </div>
        </section>
    );
}
