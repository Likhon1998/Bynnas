import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { products as staticProducts, whatWeDo as staticServices, achievements as staticAchievements } from '../data/products.js';
import { blogPosts as staticBlog } from '../data/blog.js';

const SiteContext = createContext(null);

const fallback = {
    brand: {
        name: 'BYNNAS',
        tagline: 'Live platforms for healthcare, commerce, B2B sales, audit, hospitality, and brands — designed, delivered, and supported in production.',
        story_title: 'We design, deliver, and support software that keeps operations running.',
        story_lead: 'Bynnas partners with growing organizations to build production systems around real workflows — then remains accountable after go-live.',
    },
    seo: {
        title: 'Bynnas — IT Solutions',
        description: 'Bynnas builds live platforms for hospitals, online commerce, B2B trade, audit operations, restaurants, and professional portfolios.',
    },
    hero: {},
    process: {},
    mission: {},
    clients: {},
    blog: {},
    suite: {},
    servicesSection: {},
    contact: { email: 'bynnasit@gmail.com', phone: '01781165054', website: 'https://bynnas.com' },
    nav: [
        { label: 'What We Do', href: '#what-we-do' },
        { label: 'Process', href: '#process' },
        { label: 'Our Solutions', href: '#suite', dropdown: true },
        { label: 'Clients', href: '#clients' },
        { label: 'Blog', href: '#/blog' },
        { label: 'Contact', href: '#contact' },
    ],
    products: staticProducts,
    services: staticServices,
    processSteps: [],
    achievements: staticAchievements,
    testimonials: [],
    clientLogos: [],
    blogPosts: staticBlog,
    footerLinks: {},
    socialLinks: [],
};

function normalize(payload) {
    if (!payload || typeof payload !== 'object') return fallback;
    return {
        ...fallback,
        ...payload,
        products: payload.products?.length ? payload.products : fallback.products,
        services: payload.services?.length ? payload.services : fallback.services,
        blogPosts: payload.blogPosts?.length ? payload.blogPosts : fallback.blogPosts,
        achievements: payload.achievements?.length ? payload.achievements : fallback.achievements,
        nav: payload.nav?.length ? payload.nav : fallback.nav,
    };
}

export function SiteProvider({ children }) {
    const [site, setSite] = useState(() => normalize(window.__BYNNAS_SITE__));
    const [loading, setLoading] = useState(!window.__BYNNAS_SITE__);

    useEffect(() => {
        if (window.__BYNNAS_SITE__) {
            setSite(normalize(window.__BYNNAS_SITE__));
            setLoading(false);
            return undefined;
        }

        let cancelled = false;
        fetch('/api/site')
            .then((r) => (r.ok ? r.json() : null))
            .then((data) => {
                if (!cancelled && data) setSite(normalize(data));
            })
            .catch(() => {})
            .finally(() => {
                if (!cancelled) setLoading(false);
            });

        return () => {
            cancelled = true;
        };
    }, []);

    const value = useMemo(() => ({ site, loading }), [site, loading]);

    return <SiteContext.Provider value={value}>{children}</SiteContext.Provider>;
}

export function useSite() {
    const ctx = useContext(SiteContext);
    if (!ctx) throw new Error('useSite must be used within SiteProvider');
    return ctx;
}

export function useSiteData() {
    return useSite().site;
}
