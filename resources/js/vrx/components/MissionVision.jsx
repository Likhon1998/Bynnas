import { useSiteData } from '../site/SiteContext.jsx';

export default function MissionVision() {
    const site = useSiteData();
    const mission = site.mission || {};
    const metrics = Array.isArray(mission.metrics) && mission.metrics.length
        ? mission.metrics
        : [
            { value: '24/7', label: 'Support availability' },
            { value: '98.6%', label: 'Platform uptime (30-day)' },
            { value: '12,500+', label: 'Users on our systems' },
            { value: '5', label: 'Products in production' },
        ];

    return (
        <section id="mission" className="mission">
            <div className="mission-band">
                <div className="mission-copy">
                    <h2>{mission.title || 'Let’s discuss your next system.'}</h2>
                    <p>{mission.description || 'Share your operational priorities. We will outline a practical path from requirements to production.'}</p>
                    <a className="cta cta--white" href={mission.cta_href || '#contact'}>
                        {mission.cta_label || 'Contact us'}
                    </a>
                </div>
                <div className="mission-metrics" data-mission>
                    {metrics.map((item) => (
                        <article key={item.label}>
                            <strong>{item.value}</strong>
                            <p>{item.label}</p>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
