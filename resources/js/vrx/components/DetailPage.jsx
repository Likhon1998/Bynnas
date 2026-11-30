import { useEffect, useRef } from 'react';
import gsap from 'gsap';
import {
    productAccent,
    productHref,
    productIcons,
    productIndustry,
    productMeta,
    productShort,
    productUrl,
} from './ProductIcons.jsx';
import { getProductDetails } from '../data/productDetails.js';
import liveHospital from '../assets/images/products/hospital.png';
import liveOnline from '../assets/images/products/online.png';
import liveTrade from '../assets/images/products/trade.png';
import liveAudit from '../assets/images/products/audit.png';
import liveRestora from '../assets/images/products/restora.png';
import liveVeenso from '../assets/images/products/veenso.png';

/** Real captures of each live product website */
const productShots = {
    hospital: liveHospital,
    online: liveOnline,
    trade: liveTrade,
    audit: liveAudit,
    restora: liveRestora,
    veenso: liveVeenso,
};

const serviceMeta = {
    build: { label: 'Build', accent: '#06b6d4' },
    integrate: { label: 'Connect', accent: '#7c3aed' },
    deploy: { label: 'Deploy', accent: '#10b981' },
    support: { label: 'Support', accent: '#ec4899' },
};

const serviceIcons = {
    build: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="3" fill="none" stroke="currentColor" strokeWidth="1.5" />
            <path d="M8 12l2 2 4-4" fill="none" stroke="currentColor" strokeWidth="1.5" />
        </svg>
    ),
    integrate: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="6" cy="12" r="2" fill="none" stroke="currentColor" strokeWidth="1.5" />
            <circle cx="18" cy="6" r="2" fill="none" stroke="currentColor" strokeWidth="1.5" />
            <circle cx="18" cy="18" r="2" fill="none" stroke="currentColor" strokeWidth="1.5" />
        </svg>
    ),
    deploy: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 3L3 8v8l9 5 9-5V8z" fill="none" stroke="currentColor" strokeWidth="1.5" />
        </svg>
    ),
    support: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" strokeWidth="1.5" />
            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" fill="none" stroke="currentColor" strokeWidth="1.5" />
        </svg>
    ),
};

const sectionIcons = [
    <svg key="0" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" fill="none" stroke="currentColor" strokeWidth="1.5" /><path d="M12 12l8-4.5M12 12v9M12 12L4 7.5" fill="none" stroke="currentColor" strokeWidth="1.5" /></svg>,
    <svg key="1" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" /></svg>,
    <svg key="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M5 10l7-7 7 7" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" /></svg>,
];

function hostLabel(url) {
    if (!url) return null;
    try {
        return new URL(url).host.replace(/^www\./, '');
    } catch {
        return url.replace(/^https?:\/\//, '').replace(/\/$/, '');
    }
}

function itemLabel(item) {
    return productShort(item) || serviceMeta[item.id]?.label || item.title;
}

function itemAccent(item) {
    return productAccent(item) || serviceMeta[item.id]?.accent || item.accent || '#7c3aed';
}

function itemIcon(item) {
    return productIcons[item.id] || serviceIcons[item.id] || productIcons.hospital;
}

function itemFace(item) {
    return productShots[item.id] || item.image || liveHospital;
}

export default function DetailPage({ kind, item, siblings }) {
    const ref = useRef(null);
    const isProduct = kind === 'product';
    const face = itemFace(item);
    const prefix = isProduct ? '#/products/' : '#/do/';
    const backHref = isProduct ? '#suite' : '#what-we-do';
    const backLabel = isProduct ? 'All products' : 'All services';
    const label = itemLabel(item);
    const accent = itemAccent(item);
    const industry = isProduct ? productIndustry(item) : item.kicker;
    const liveUrl = isProduct ? productUrl(item) : null;
    const liveHost = hostLabel(liveUrl);
    const email = (typeof window !== 'undefined' && window.__BYNNAS_SITE__?.contact?.email) || 'bynnasit@gmail.com';

    const rich = isProduct ? getProductDetails(item.id) : null;

    const hook = {
        hook: item.hook || item.text || 'Built for teams that cannot afford downtime.',
        cta: item.cta || (liveUrl ? `Open ${label}` : isProduct ? 'Request this product' : 'Talk to us'),
        win: item.win || item.lead,
    };

    function contactHref(productName) {
        const subject = encodeURIComponent(`Product inquiry: ${productName}`);
        const body = encodeURIComponent(
            `Hi Bynnas team,\n\nI want to discuss ${productName} for my organization.\n\nOrganization:\nLocation:\nTeam size:\n\nThanks.`,
        );
        return `mailto:${email}?subject=${subject}&body=${body}`;
    }

    const primaryHref = liveUrl || contactHref(item.title);
    const related = isProduct
        ? siblings.filter((sib) => sib.id !== item.id)
        : siblings.filter((sib) => sib.id !== item.id).slice(0, 3);

    useEffect(() => {
        window.scrollTo(0, 0);
        const root = ref.current;
        if (!root) return undefined;

        const switcher = root.querySelector('.detail-switch');
        const activeChip = root.querySelector('.detail-switch__chip.is-active');
        if (switcher && activeChip) {
            const left = activeChip.offsetLeft - (switcher.clientWidth - activeChip.offsetWidth) / 2;
            switcher.scrollLeft = Math.max(0, left);
        }

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced) return undefined;
        const ctx = gsap.context(() => {
            gsap.from('.detail-page .detail-reveal', {
                y: 22,
                opacity: 0,
                duration: 0.6,
                stagger: 0.07,
                ease: 'power2.out',
            });
        }, ref);
        return () => ctx.revert();
    }, [item.id]);

    return (
        <section
            className={`detail-page${isProduct ? ' detail-page--product' : ''}`}
            ref={ref}
            style={{ '--pd': accent }}
        >
            <div className="detail-shell">
                <div className="detail-topbar detail-reveal">
                    <a className="detail-back" href={backHref}>
                        <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true">
                            <path d="M13 8H3M7 4L3 8l4 4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                        {backLabel}
                    </a>

                    <nav className="detail-switch" aria-label={isProduct ? 'Switch product' : 'Switch service'}>
                        {siblings.map((sib) => {
                            const tabAccent = itemAccent(sib);
                            return (
                                <a
                                    key={sib.id}
                                    href={`${prefix}${sib.id}`}
                                    className={`detail-switch__chip${sib.id === item.id ? ' is-active' : ''}`}
                                    style={{ '--tab': tabAccent }}
                                    title={itemLabel(sib)}
                                >
                                    <span className="detail-switch__icon">{itemIcon(sib)}</span>
                                    <span className="detail-switch__name">{itemLabel(sib)}</span>
                                </a>
                            );
                        })}
                    </nav>
                </div>
            </div>

            <div className={`detail-hero detail-reveal${isProduct ? ' detail-hero--product' : ''}`}>
                {isProduct ? (
                    <div className="detail-browser">
                        <div className="detail-browser__chrome" aria-hidden="true">
                            <span className="detail-browser__dots">
                                <i /><i /><i />
                            </span>
                            <div className="detail-browser__url">
                                <span className="detail-browser__lock" />
                                {liveHost || 'bynnas.com'}
                            </div>
                            {liveUrl && (
                                <a className="detail-browser__open" href={liveUrl} target="_blank" rel="noreferrer">
                                    Open live
                                </a>
                            )}
                        </div>
                        <div className="detail-hero__shot detail-hero__shot--live">
                            <img src={face} alt={`${item.title} live website`} loading="eager" fetchpriority="high" decoding="async" />
                        </div>
                    </div>
                ) : (
                    <div className="detail-hero__shot">
                        <img src={face} alt={`${item.title}`} loading="eager" fetchpriority="high" decoding="async" />
                    </div>
                )}

                <div className="detail-hero__bar">
                    <div className="detail-hero__bar-inner">
                        <div className="detail-hero__bar-copy">
                            <span className="detail-kicker">{industry || item.kicker}</span>
                            <h1>{item.title}</h1>
                            <p className="detail-hook">{hook.hook}</p>
                            <p className="detail-tagline">{item.text}</p>
                        </div>
                        <div className="detail-hero__bar-actions">
                            <a
                                className="detail-actions__primary"
                                href={primaryHref}
                                {...(liveUrl ? { target: '_blank', rel: 'noreferrer' } : {})}
                            >
                                {hook.cta}
                                <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true">
                                    <path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                            </a>
                            <a className="detail-actions__ghost" href={contactHref(item.title)}>
                                Talk to sales
                            </a>
                            <ul className="detail-proof">
                                <li>{liveUrl ? 'Live in production' : 'Demo available'}</li>
                                <li>Built for real operations</li>
                                <li>Support after go-live</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div className="detail-shell detail-shell--body">
                {(hook.win || item.lead || rich?.scene) && (
                    <div className="detail-band detail-reveal">
                        <p>{hook.win || item.lead}</p>
                        {rich?.scene && <p className="detail-band__scene">{rich.scene}</p>}
                    </div>
                )}

                {rich?.outcomes?.length > 0 && (
                    <div className="detail-outcomes detail-reveal" aria-label={`${label} outcomes`}>
                        {rich.outcomes.map((stat) => (
                            <article key={stat.label} className="detail-outcomes__card">
                                <strong>{stat.value}</strong>
                                <span>{stat.label}</span>
                                <em>{stat.hint}</em>
                            </article>
                        ))}
                    </div>
                )}

                <div className="detail-section-head detail-section-head--left detail-reveal">
                    <span className="section-kicker">Why it wins</span>
                    <h2>What teams gain on day one</h2>
                </div>

                <div className="detail-highlights detail-reveal">
                    {(item.sections || []).map((block, i) => (
                        <article key={block.title} className="detail-highlight" style={{ '--hi': accent }}>
                            <div className="detail-highlight__top">
                                <span className="detail-highlight__n">{String(i + 1).padStart(2, '0')}</span>
                                <span className="detail-highlight__icon">{sectionIcons[i % sectionIcons.length]}</span>
                            </div>
                            <h3>{block.title}</h3>
                            <p>{block.text}</p>
                        </article>
                    ))}
                </div>

                {rich?.audience?.length > 0 && (
                    <div className="detail-audience detail-reveal">
                        <div className="detail-section-head detail-section-head--left">
                            <span className="section-kicker">Built for</span>
                            <h2>Who gets value from {label}</h2>
                        </div>
                        <div className="detail-audience__grid">
                            {rich.audience.map((person) => (
                                <article key={person.title} className="detail-audience__card">
                                    <h3>{person.title}</h3>
                                    <p>{person.text}</p>
                                </article>
                            ))}
                        </div>
                    </div>
                )}

                {rich?.journey?.length > 0 && (
                    <div className="detail-journey detail-reveal">
                        <div className="detail-section-head detail-section-head--left">
                            <span className="section-kicker">How it flows</span>
                            <h2>A day with {label}</h2>
                            <p>From first click to operational follow-through — the path users actually take.</p>
                        </div>
                        <ol className="detail-journey__list">
                            {rich.journey.map((step, i) => (
                                <li key={step.title} className="detail-journey__step">
                                    <span className="detail-journey__n">{String(i + 1).padStart(2, '0')}</span>
                                    <div>
                                        <h3>{step.title}</h3>
                                        <p>{step.text}</p>
                                    </div>
                                </li>
                            ))}
                        </ol>
                    </div>
                )}

                <div className="detail-features detail-reveal">
                    <div className="detail-section-head detail-section-head--left">
                        <span className="section-kicker">Capabilities</span>
                        <h2>What ships with {label}</h2>
                    </div>
                    <ul className="detail-tags">
                        {(item.points || []).map((point) => (
                            <li key={point}>
                                <span className="detail-tags__check" aria-hidden="true">
                                    <svg viewBox="0 0 16 16" width="12" height="12">
                                        <path d="M3.5 8.5l3 3 6-7" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" />
                                    </svg>
                                </span>
                                {point}
                            </li>
                        ))}
                    </ul>
                </div>

                {rich?.fit?.length > 0 && (
                    <div className="detail-fit detail-reveal">
                        <div className="detail-section-head detail-section-head--left">
                            <span className="section-kicker">Best fit</span>
                            <h2>You will feel at home if…</h2>
                        </div>
                        <ul className="detail-fit__list">
                            {rich.fit.map((line) => (
                                <li key={line}>
                                    <span className="detail-fit__mark" aria-hidden="true" />
                                    {line}
                                </li>
                            ))}
                        </ul>
                    </div>
                )}

                {isProduct && related.length > 0 && (
                    <div className="detail-related detail-reveal">
                        <div className="detail-section-head detail-section-head--left">
                            <span className="section-kicker">More products</span>
                            <h2>Explore the lineup</h2>
                        </div>
                        <div className="detail-related__grid">
                            {related.map((sib) => {
                                const sibUrl = productUrl(sib);
                                const sibHost = hostLabel(sibUrl);
                                return (
                                    <a
                                        key={sib.id}
                                        className="detail-related__card"
                                        href={productHref(sib)}
                                        style={{ '--pi': itemAccent(sib) }}
                                    >
                                        <img src={itemFace(sib)} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                                        <div className="detail-related__shade" aria-hidden="true" />
                                        <div className="detail-related__copy">
                                            <strong>{itemLabel(sib)}</strong>
                                            <span>{productIndustry(sib) || productMeta[sib.id]?.industry}</span>
                                            {sibHost && <em>{sibHost}</em>}
                                        </div>
                                    </a>
                                );
                            })}
                        </div>
                    </div>
                )}

                <div className="detail-order detail-reveal">
                    <div className="detail-order__copy">
                        <span className="detail-order__eyebrow">Ready when you are</span>
                        <h2>{liveUrl ? `See ${label} live` : `Bring ${label} into production`}</h2>
                        <p>
                            {liveUrl
                                ? `Open ${liveHost} or talk with us about rollout, training, and ongoing support.`
                                : 'Send a request from this page. We will confirm fit, timeline, and next steps.'}
                        </p>
                    </div>
                    <div className="detail-order__actions">
                        <a
                            className="detail-actions__primary"
                            href={primaryHref}
                            {...(liveUrl ? { target: '_blank', rel: 'noreferrer' } : {})}
                        >
                            {hook.cta}
                            <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true">
                                <path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" />
                            </svg>
                        </a>
                        <a className="detail-order__mail" href={`mailto:${email}`}>
                            {email}
                        </a>
                    </div>
                </div>
            </div>

            <div className="detail-sticky" aria-label="Quick action">
                <div className="detail-sticky__inner">
                    <div>
                        <strong>{item.title}</strong>
                        <span>{liveHost || 'Request pricing & demo'}</span>
                    </div>
                    <a href={primaryHref} {...(liveUrl ? { target: '_blank', rel: 'noreferrer' } : {})}>
                        {hook.cta}
                    </a>
                </div>
            </div>
        </section>
    );
}
