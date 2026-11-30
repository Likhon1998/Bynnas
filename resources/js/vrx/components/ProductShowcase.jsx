import { useState } from 'react';
import { useSiteData } from '../site/SiteContext.jsx';
import {
    productAccent,
    productHref,
    productIndustry,
    productShort,
    productUrl,
} from './ProductIcons.jsx';
import imgHospital from '../assets/images/suite/hospital.jpg';
import imgOnline from '../assets/images/suite/online.jpg';
import imgTrade from '../assets/images/suite/trade.jpg';
import imgAudit from '../assets/images/suite/audit.jpg';
import imgRestora from '../assets/images/suite/restora.jpg';
import imgVeenso from '../assets/images/suite/veenso.jpg';

const faceById = {
    hospital: imgHospital,
    online: imgOnline,
    trade: imgTrade,
    audit: imgAudit,
    restora: imgRestora,
    veenso: imgVeenso,
};

const ORDER = ['hospital', 'online', 'trade', 'audit', 'restora', 'veenso'];

export default function ProductShowcase() {
    const site = useSiteData();
    const fromSite = (site.products || []).filter((p) => ORDER.includes(p.id));
    const pillars = fromSite.length
        ? [...fromSite].sort((a, b) => ORDER.indexOf(a.id) - ORDER.indexOf(b.id))
        : [];
    const [active, setActive] = useState(null);

    return (
        <section id="suite" className="suite">
            <header className="suite__header">
                <p className="suite__label">Dedicated Products</p>
                <h2>Live platforms for healthcare, commerce, sales, audit, hospitality, and brands.</h2>
                <p className="suite__lead">
                    Hospital, Online, Trade, Audit, Restora, and Veenso — production systems your teams and customers already use.
                </p>
            </header>

            <div className="suite-pillars" onMouseLeave={() => setActive(null)}>
                {pillars.map((product, index) => {
                    const isActive = active === index;
                    const short = productShort(product);
                    const industry = productIndustry(product);
                    const accent = productAccent(product);
                    const live = productUrl(product);
                    const detail = productHref(product);
                    const image = faceById[product.id];

                    return (
                        <article
                            key={product.id}
                            className={`suite-pillar${isActive ? ' is-active' : ''}${active === null ? ' is-idle' : ''}`}
                            style={{ '--pi': accent }}
                            onMouseEnter={() => setActive(index)}
                            onFocus={() => setActive(index)}
                            onBlur={(event) => {
                                if (!event.currentTarget.parentElement?.contains(event.relatedTarget)) {
                                    setActive(null);
                                }
                            }}
                            tabIndex={0}
                            aria-expanded={isActive}
                            aria-label={short}
                        >
                            <img
                                className="suite-pillar__img"
                                src={image}
                                alt=""
                                width="960"
                                height="1200"
                                loading={index < 2 ? 'eager' : 'lazy'}
                                decoding="async"
                                fetchpriority={index === 0 ? 'high' : 'low'}
                            />
                            <div className="suite-pillar__shade" aria-hidden="true" />

                            <p className="suite-pillar__rail" aria-hidden={isActive}>
                                <span>{short}</span>
                            </p>

                            <div className="suite-pillar__panel">
                                <p className="suite-pillar__industry">{industry}</p>
                                <h3>{short}</h3>
                                <p>{product.text}</p>
                                <div className="suite-pillar__links">
                                    <a
                                        href={detail}
                                        tabIndex={isActive ? 0 : -1}
                                        onFocus={() => setActive(index)}
                                    >
                                        Overview
                                        <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true">
                                            <path
                                                d="M3 8h10M9 4l4 4-4 4"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="1.7"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                            />
                                        </svg>
                                    </a>
                                    {live && (
                                        <a
                                            className="suite-pillar__live"
                                            href={live}
                                            target="_blank"
                                            rel="noreferrer"
                                            tabIndex={isActive ? 0 : -1}
                                            onFocus={() => setActive(index)}
                                        >
                                            Live site
                                        </a>
                                    )}
                                </div>
                            </div>
                        </article>
                    );
                })}
            </div>
        </section>
    );
}
