import { useEffect, useRef } from 'react';
import { playHeroIntro } from '../animations/heroAnimations.js';
import { useSiteData } from '../site/SiteContext.jsx';

// Served from /public so HTML can preload it before React boots.
const heroPhoto = '/images/hero.jpg';

export default function Hero() {
    const ref = useRef(null);
    const site = useSiteData();
    const hero = site.hero || {};

    const lineOne = hero.line_one || 'Software that';
    const lineTwo = hero.line_two || 'strengthens your';
    const highlight = hero.title_highlight || 'Business Operations';
    const subline =
        hero.description ||
        'Designed, delivered, and supported for production environments.';

    useEffect(() => {
        const cleanup = playHeroIntro(ref.current);
        return () => {
            if (typeof cleanup === 'function') cleanup();
        };
    }, []);

    return (
        <section id="home" className="hero" ref={ref}>
            <div className="hero-banner">
                <div className="hero-media">
                    <img
                        className="hero-media__img"
                        src={heroPhoto}
                        alt="Team collaborating on software around one shared workspace"
                        width="1600"
                        height="1000"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                    />
                    <div className="hero-media__veil" aria-hidden="true" />
                </div>

                <div className="hero-shell">
                    <header className="hero-copy">
                        <h1 className="hero-title">
                            <span className="hero-title__line">{lineOne}</span>
                            <span className="hero-title__line">{lineTwo}</span>
                            <span className="hero-title__line hero-title__accent">{highlight}</span>
                        </h1>
                        <p className="hero-subline">{subline}</p>
                    </header>
                </div>
            </div>
        </section>
    );
}
