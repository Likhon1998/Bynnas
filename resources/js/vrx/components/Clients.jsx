import { Fragment } from 'react';
import { useSiteData } from '../site/SiteContext.jsx';

const DEFAULT_QUOTES = [
    {
        text: 'They built our restaurant management system from scratch. Staff picked it up in two days — we have not looked back since.',
        by: 'Operations Manager',
        company: 'Hospitality Group',
        initial: 'O',
        color: '#f59e0b',
        rating: 5,
    },
    {
        text: 'Our pharmacy needed something very specific. Bynnas understood that and delivered exactly what we asked for, on schedule.',
        by: 'Head of IT',
        company: 'Pharmacy Chain',
        initial: 'H',
        color: '#10b981',
        rating: 5,
    },
    {
        text: 'Solid work, on time, and they actually pick up the phone when something breaks. That alone is worth more than any feature list.',
        by: 'Fleet Operations Lead',
        company: 'Transport Company',
        initial: 'F',
        color: '#6366f1',
        rating: 5,
    },
];

const Stars = ({ count = 5 }) => (
    <div className="tcard__stars">
        {[...Array(count)].map((_, i) => (
            <svg key={i} viewBox="0 0 16 16" width="14" height="14" fill="#f59e0b">
                <path d="M8 1l1.8 3.7 4.2.6-3 2.9.7 4.1L8 10.4l-3.7 1.9.7-4.1-3-2.9 4.2-.6z" />
            </svg>
        ))}
    </div>
);

function resolveQuotes(testimonials) {
    const fromCms = Array.isArray(testimonials) ? testimonials.filter(Boolean) : [];
    if (fromCms.length >= 3) return fromCms.slice(0, 3);

    const merged = [...fromCms];
    for (const quote of DEFAULT_QUOTES) {
        if (merged.length >= 3) break;
        const exists = merged.some(
            (item) => item.text === quote.text || (`${item.company}-${item.by}` === `${quote.company}-${quote.by}`),
        );
        if (!exists) merged.push(quote);
    }
    return merged;
}

function renderClientsTitle(title) {
    if (!title) {
        return (
            <>
                Trusted by teams who
                <br />
                depend on their systems
            </>
        );
    }

    const parts = String(title)
        .split(/<br\s*\/?>/gi)
        .map((part) => part.replace(/\s+/g, ' ').trim())
        .filter(Boolean);

    if (parts.length > 1) {
        return (
            <>
                {parts.map((part, index) => (
                    <Fragment key={`${part}-${index}`}>
                        {index > 0 && <br />}
                        {part}
                    </Fragment>
                ))}
            </>
        );
    }

    return String(title)
        .replace(/<[^>]*>/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

export default function Clients() {
    const site = useSiteData();
    const clients = site.clients || {};
    const quotes = resolveQuotes(site.testimonials);

    return (
        <section id="stories" className="clients">
            <div className="section-wrap">
                <div className="clients__head">
                    <span className="section-kicker">{clients.kicker || 'Client stories'}</span>
                    <h2 className="clients__title">{renderClientsTitle(clients.title)}</h2>
                    <p className="clients__sub">
                        {clients.subtitle || 'Perspectives from live deployments across healthcare, commerce, audit, and hospitality.'}
                    </p>
                </div>

                <div className="tcards">
                    {quotes.map((q) => (
                        <article key={`${q.company}-${q.by}`} className="tcard" style={{ '--tc': q.color || '#7c3aed' }}>
                            <svg className="tcard__qmark" viewBox="0 0 40 32" fill="none">
                                <path d="M0 32V19.2C0 8.533 5.333 2.133 16 0l2.4 3.2C12.267 4.8 9.2 8.533 8.8 14.4H16V32H0Zm24 0V19.2C24 8.533 29.333 2.133 40 0l2.4 3.2C36.267 4.8 33.2 8.533 32.8 14.4H40V32H24Z" fill="currentColor" />
                            </svg>
                            <Stars count={q.rating || 5} />
                            <p className="tcard__text">{q.text}</p>
                            <div className="tcard__author">
                                <span className="tcard__avatar" style={{ background: q.color || '#7c3aed' }}>
                                    {q.initial || (q.by || '?').charAt(0)}
                                </span>
                                <div>
                                    <strong className="tcard__name">{q.by}</strong>
                                    <span className="tcard__company">{q.company}</span>
                                </div>
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
