import { useSiteData } from '../site/SiteContext.jsx';
import teamPhoto from '../assets/images/blog/system-integration.jpg';

const offerings = [
    {
        num: '01',
        tag: 'Research',
        title: 'Understand the job',
        text: 'We watch how your team works day to day — where time is lost, where mistakes happen, and what the interface must make easy.',
        icon: (
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                <circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" strokeWidth="1.6" />
                <path d="M16.2 16.2 20 20" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
            </svg>
        ),
    },
    {
        num: '02',
        tag: 'Design',
        title: 'Shape clear screens',
        text: 'We map roles, steps, and layouts so people can finish a task without hunting, guessing, or calling for help.',
        icon: (
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                <path d="M4 7h16M4 12h10M4 17h13" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
                <circle cx="18.5" cy="12" r="2.2" fill="none" stroke="currentColor" strokeWidth="1.6" />
            </svg>
        ),
    },
    {
        num: '03',
        tag: 'Build',
        title: 'Ship what people can use',
        text: 'We turn the design into stable software that holds up on busy days — then we put it in the hands of the people who need it.',
        icon: (
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                <path d="M5 16V8l7-4 7 4v8l-7 4-7-4Z" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinejoin="round" />
                <path d="M5 8l7 4 7-4M12 12v8" fill="none" stroke="currentColor" strokeWidth="1.6" />
            </svg>
        ),
    },
    {
        num: '04',
        tag: 'Support',
        title: 'Stay after launch',
        text: 'We train your team, fix rough edges, and adjust the product based on real use — so it gets better, not abandoned.',
        icon: (
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                <path d="M12 4v4M12 16v4M4 12h4M16 12h4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
                <circle cx="12" cy="12" r="3.2" fill="none" stroke="currentColor" strokeWidth="1.6" />
            </svg>
        ),
    },
];

function renderValueTitle(rawTitle) {
    const fallback = (
        <>
            Software that fits the way
            <br />
            your team already works.
        </>
    );

    if (!rawTitle) return fallback;

    const title = String(rawTitle).trim();
    if (!title) return fallback;

    // Respect explicit line breaks from CMS.
    if (/<br\s*\/?>/i.test(title)) {
        const parts = title.split(/<br\s*\/?>/gi).map((part) => part.replace(/\s+/g, ' ').trim()).filter(Boolean);
        return (
            <>
                {parts.map((part, index) => (
                    <span key={`${part}-${index}`}>
                        {index > 0 && <br />}
                        {part}
                    </span>
                ))}
            </>
        );
    }

    // Smart split for the known default copy.
    if (/software that fits the way your team already works\.?/i.test(title)) {
        return fallback;
    }

    return title;
}

export default function ExperienceSection() {
    const site = useSiteData();
    const section = site.servicesSection || {};

    return (
        <section id="what-we-do" className="value">
            <div className="value__media" aria-hidden="true">
                <img
                    className="value__media-img"
                    src={teamPhoto}
                    alt=""
                    width="1100"
                    height="720"
                    loading="lazy"
                    decoding="async"
                    fetchpriority="low"
                />
                <div className="value__media-shade" />
                <div className="value__media-glow" />
            </div>

            <div className="value__panel">
                <div className="value__wrap">
                    <header className="value__head">
                        <p className="value__kicker">{section.kicker || 'What we do'}</p>
                        <h2 className="value__title">
                            {renderValueTitle(section.title)}
                        </h2>
                        <p className="value__lead">
                            {section.subtitle
                                || 'We research the workflow, design clear screens, build reliable software, and stay with you after go-live.'}
                        </p>
                    </header>

                    <ol className="value__flow" aria-label="What we do">
                        {offerings.map((item, index) => (
                            <li key={item.num} className="value-card">
                                <div className="value-card__top">
                                    <span className="value-card__icon">{item.icon}</span>
                                    <span className="value-card__num">{item.num}</span>
                                </div>
                                <p className="value-card__tag">{item.tag}</p>
                                <h3 className="value-card__title">{item.title}</h3>
                                <p className="value-card__text">{item.text}</p>
                                {index < offerings.length - 1 ? (
                                    <span className="value-card__connector" aria-hidden="true" />
                                ) : null}
                            </li>
                        ))}
                    </ol>
                </div>
            </div>
        </section>
    );
}
