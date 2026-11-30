import { lazy, Suspense, useEffect, useRef, useState } from 'react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Navigation from './components/Navigation.jsx';
import Hero from './components/Hero.jsx';
import Process from './components/Process.jsx';
import AboutCompany from './components/AboutCompany.jsx';
import ExperienceSection from './components/ExperienceSection.jsx';
import ProductShowcase from './components/ProductShowcase.jsx';
import Clients from './components/Clients.jsx';
import Footer from './components/Footer.jsx';
import Atmosphere from './components/Atmosphere.jsx';
import { parseHash } from './components/FeatureIcon.jsx';
import { useSiteData } from './site/SiteContext.jsx';
import { initScrollAnimations } from './animations/scrollAnimations.js';
import { initParallax } from './animations/parallax.js';

// Heavy image sections load after first paint so hero/about get bandwidth first.
const Achievements = lazy(() => import('./components/Achievements.jsx'));
const OfficeInvite = lazy(() => import('./components/OfficeInvite.jsx'));
const BlogIndex = lazy(() => import('./components/BlogIndex.jsx'));
const BlogPost = lazy(() => import('./components/BlogPost.jsx'));
const DetailPage = lazy(() => import('./components/DetailPage.jsx'));

gsap.registerPlugin(ScrollTrigger);

export default function App() {
    const site = useSiteData();
    const products = site.products || [];
    const services = site.services || [];
    const blogPosts = site.blogPosts || [];
    const rootRef = useRef(null);
    const [route, setRoute] = useState(() => parseHash());

    useEffect(() => {
        const onHash = () => {
            const next = parseHash();
            const hash = window.location.hash || '';
            setRoute(next);
            const isAppPath = next.type !== 'home' || hash === '#/' || hash === '#' || hash === '';
            if (isAppPath) {
                window.scrollTo(0, 0);
            }
        };
        window.addEventListener('hashchange', onHash);
        return () => window.removeEventListener('hashchange', onHash);
    }, []);

    useEffect(() => {
        if (route.type !== 'home') return undefined;
        const hash = window.location.hash || '';
        if (!hash || hash.startsWith('#/')) return undefined;
        const id = hash.slice(1);
        if (!id) return undefined;

        let cancelled = false;
        const scrollToSection = () => {
            if (cancelled) return;
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return true;
            }
            return false;
        };

        // Wait until home sections mount after leaving a product/blog route.
        const frame = window.requestAnimationFrame(() => {
            if (scrollToSection()) return;
            window.setTimeout(scrollToSection, 80);
            window.setTimeout(scrollToSection, 220);
        });

        return () => {
            cancelled = true;
            window.cancelAnimationFrame(frame);
        };
    }, [route]);

    useEffect(() => {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (route.type !== 'home') return undefined;

        let cancelled = false;
        const ctx = gsap.context(() => {
            if (!reduced) {
                initScrollAnimations();
                initParallax();
            }
        }, rootRef);

        const refresh = () => {
            if (!cancelled) ScrollTrigger.refresh();
        };
        const timer = window.setTimeout(refresh, 120);
        window.addEventListener('load', refresh);
        document.fonts?.ready?.then(refresh);

        return () => {
            cancelled = true;
            window.clearTimeout(timer);
            window.removeEventListener('load', refresh);
            ctx.revert();
            ScrollTrigger.getAll().forEach((t) => t.kill());
        };
    }, [route]);

    const product = route.type === 'product' ? products.find((p) => p.id === route.slug) : null;
    const service = route.type === 'do' ? services.find((p) => p.id === route.slug) : null;
    const article = route.type === 'blog' ? blogPosts.find((p) => p.id === route.slug) : null;
    const showBlogList = route.type === 'blog-list';
    const isHome = route.type === 'home';

    return (
        <div ref={rootRef} className="vrx-page">
            <Atmosphere />
            <Navigation home={isHome} />
            <main>
                {isHome && (
                    <>
                        <Hero />
                        <AboutCompany />
                        <ExperienceSection />
                        <ProductShowcase />
                        <Process />
                        <Suspense fallback={null}>
                            <Achievements />
                        </Suspense>
                        <Clients />
                        <Suspense fallback={null}>
                            <OfficeInvite />
                        </Suspense>
                    </>
                )}
                <Suspense fallback={null}>
                    {product && <DetailPage kind="product" item={product} siblings={products} />}
                    {service && <DetailPage kind="do" item={service} siblings={services} />}
                    {showBlogList && <BlogIndex />}
                    {article && <BlogPost post={article} />}
                </Suspense>
                {!isHome && !product && !service && !showBlogList && !article && (
                    <section className="detail-page">
                        <div className="detail-shell detail-shell--empty">
                            <span className="section-kicker">404</span>
                            <h1>Page not found</h1>
                            <p className="detail-lead">That link does not match a product, service, or article.</p>
                            <a className="cta cta--primary" href="#/">
                                Return to home
                            </a>
                        </div>
                    </section>
                )}
            </main>
            <Footer />
        </div>
    );
}
