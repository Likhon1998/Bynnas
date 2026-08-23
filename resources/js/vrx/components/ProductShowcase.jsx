import { useState } from 'react';
import { useSiteData } from '../site/SiteContext.jsx';
import restora from '../assets/images/restora-face.png';
import webpos from '../assets/images/webpos-face.png';
import pos from '../assets/images/product-pos.png';
import core from '../assets/images/hero-luxury-core.png';
import ops from '../assets/images/ops-woman.png';
import hands from '../assets/images/footer-ops-hands.png';

const faces = { restora, webpos, pos, core, ops, hands, ai: core };

const icons = {
    restors: <svg viewBox="0 0 24 24"><path d="M4 11h16v8H4zM7 11V8a5 5 0 0 1 10 0v3" fill="none" stroke="currentColor" strokeWidth="1.5" /></svg>,
    webpos: <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="2" fill="none" stroke="currentColor" strokeWidth="1.5" /><path d="M8 21h8" fill="none" stroke="currentColor" strokeWidth="1.5" /></svg>,
    port: <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" strokeWidth="1.5" /><path d="M12 4v16M4 12h16" fill="none" stroke="currentColor" strokeWidth="1.5" /></svg>,
    pharma: <svg viewBox="0 0 24 24"><rect x="9" y="3" width="6" height="18" rx="3" fill="none" stroke="currentColor" strokeWidth="1.5" /><path d="M12 8v8M8 12h8" fill="none" stroke="currentColor" strokeWidth="1.5" /></svg>,
    bus: <svg viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="10" rx="2" fill="none" stroke="currentColor" strokeWidth="1.5" /><circle cx="7" cy="18" r="1.5" /><circle cx="17" cy="18" r="1.5" /></svg>,
};

export default function ProductShowcase() {
    const site = useSiteData();
    const suite = site.suite || {};
    const products = site.products || [];
    const [active, setActive] = useState(0);
    const item = products[active] || products[0];
    if (!item) return null;

    const accent = item.accent || '#7c3aed';
    const img = item.image || faces[item.face] || core;
    const industry = item.industry || item.kicker || 'Product';

    return (
        <section id="suite" className="suite">
            <header className="suite__header">
                <h2>{suite.title || 'Our products'}</h2>
                <p>{suite.subtitle || 'Five systems. One connected platform. Pick what you need.'}</p>
            </header>

            <div className="pcard" style={{ '--pa': accent }}>
                <div className="pcard__sidebar">
                    <p className="pcard__sidebar-label">Products</p>
                    {products.map((p, i) => (
                        <button
                            key={p.id}
                            type="button"
                            className={`pcard__tab${active === i ? ' active' : ''}`}
                            onClick={() => setActive(i)}
                            style={{ '--tab': p.accent || '#7c3aed' }}
                        >
                            <span className="pcard__tab-icon">{icons[p.id] || icons.webpos}</span>
                            <div>
                                <span className="pcard__tab-name">{p.short || p.title}</span>
                                <span className="pcard__tab-cat">{p.industry || p.kicker}</span>
                            </div>
                            <span className="pcard__tab-pip" />
                        </button>
                    ))}
                </div>

                <div className="pcard__main">
                    <div className="pcard__photo">
                        <img src={img} alt={item.title} className="pcard__photo-img" />
                        <div className="pcard__photo-mask" style={{ '--pa': accent }} />
                        <span className="pcard__photo-badge" style={{ background: accent }}>{industry}</span>
                    </div>
                    <div className="pcard__copy">
                        <h3 className="pcard__name">{item.title}</h3>
                        <p className="pcard__desc">{item.text}</p>
                        <a className="pcard__btn" href={`#/products/${item.id === 'restors' ? 'restora' : item.id}`}>
                            Explore {item.short || item.title}
                            <svg viewBox="0 0 16 16" width="14" height="14"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}
