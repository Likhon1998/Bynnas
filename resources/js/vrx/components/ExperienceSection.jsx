import { useSiteData } from '../site/SiteContext.jsx';

const defaultIcons = {
    build: (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round">
            <rect x="3" y="3" width="18" height="18" rx="3" />
            <path d="M8 12l2 2 4-4" />
        </svg>
    ),
    integrate: (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round">
            <circle cx="6" cy="12" r="2" />
            <circle cx="18" cy="6" r="2" />
            <circle cx="18" cy="18" r="2" />
            <path d="M8 12h4m0-4.5 2.5 4.5-2.5 4.5" />
        </svg>
    ),
    deploy: (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round">
            <path d="M12 3L3 8v8l9 5 9-5V8z" />
            <path d="M12 3v18M3 8l9 5 9-5" />
        </svg>
    ),
    support: (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
        </svg>
    ),
};

export default function ExperienceSection() {
    const site = useSiteData();
    const section = site.servicesSection || {};
    const services = site.services || [];
    const title = section.title || 'Full cycle — from first line of code to training your staff';
    const titleParts = title.split(/\n|<br\s*\/?>/i);

    return (
        <section id="what-we-do" className="experience">
            <div className="experience__wrap">
                <header className="experience__head">
                    <span className="section-kicker">{section.kicker || 'What we do'}</span>
                    <h2 className="experience__title">
                        {titleParts.map((line, i) => (
                            <span key={line}>
                                {i > 0 && <br />}
                                {line}
                            </span>
                        ))}
                    </h2>
                    <p className="experience__sub">
                        {section.subtitle || 'We handle everything. You focus on running your business.'}
                    </p>
                </header>

                <div className="svc-grid">
                    {services.map((s) => (
                        <a key={s.id} className="svc-card" href={`#/do/${s.id}`} style={{ '--sa': s.accent || '#7c3aed' }}>
                            <div className="svc-card__top">
                                <span className="svc-card__num">{s.num}</span>
                                <span className="svc-card__icon">{defaultIcons[s.id] || defaultIcons.build}</span>
                            </div>
                            <span className="svc-card__kicker">{s.kicker}</span>
                            <h3 className="svc-card__title">{s.title}</h3>
                            <p className="svc-card__text">{s.text}</p>
                            <span className="svc-card__cta">Learn more →</span>
                        </a>
                    ))}
                </div>
            </div>
        </section>
    );
}
