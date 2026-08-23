import { useSiteData } from '../site/SiteContext.jsx';

export default function Achievements() {
    const site = useSiteData();
    const items = site.achievements || [];

    return (
        <section id="achievements" className="achievements">
            <div className="achieve-grid">
                {items.map((item) => (
                    <article key={item.label} className="achieve-card" data-achieve>
                        <span className="achieve-value">{item.value}</span>
                        <h3>{item.label}</h3>
                    </article>
                ))}
            </div>
        </section>
    );
}
