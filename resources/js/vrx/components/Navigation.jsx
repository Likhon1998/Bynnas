import { useEffect, useRef, useState } from 'react';
import gsap from 'gsap';
import { useSiteData } from '../site/SiteContext.jsx';
import {
    productAccent,
    productHref,
    productIcons,
    productIndustry,
    productShort,
} from './ProductIcons.jsx';

const defaultNav = [
    { href: '#about', label: 'Who We Are' },
    { href: '#process', label: 'Process' },
    { href: '#suite', label: 'Products', dropdown: true },
    { href: '#clients', label: 'Clients' },
    { href: '#/blog', label: 'Blog' },
    { href: '#contact', label: 'Contact' },
];

function displayLabel(label) {
    if (label === 'What We Do') return 'Who We Are';
    if (label === 'Our Solutions' || label === 'Products') return 'Products';
    return label;
}

export function goTo(href) {
    if (href.startsWith('#/')) {
        window.location.hash = href;
        return;
    }

    const id = href.replace(/^#/, '');
    const el = document.getElementById(id);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        if (window.location.hash !== href) {
            history.replaceState(null, '', href);
        }
        return;
    }

    // Leaving a product/blog route — jump home first, then land on the section.
    if (window.location.hash !== href) {
        window.location.hash = href;
    } else {
        window.dispatchEvent(new HashChangeEvent('hashchange'));
    }
}

function activeFromHash(home) {
    const hash = window.location.hash || '';
    if (hash.startsWith('#/blog')) return 'Blog';
    if (hash.startsWith('#/products/') || hash === '#suite') return 'Products';
    if (hash === '#clients' || hash === '#stories') return 'Clients';
    if (hash === '#process') return 'Process';
    if (hash === '#contact') return 'Contact';
    if (hash === '#about' || hash === '#what-we-do') return 'Who We Are';
    if (!home) return 'Who We Are';
    return 'Who We Are';
}

export default function Navigation({ home }) {
    const site = useSiteData();
    const brand = site.brand?.name || 'BYNNAS';
    const navRef = useRef(null);
    const sectionLinks = (site.nav?.length ? site.nav : defaultNav).map((item) => {
        const label = displayLabel(item.label);
        return {
            href: item.href,
            label,
            dropdown: item.dropdown || label === 'Our Solutions' || label === 'Products' || label === 'Dedicated Products',
        };
    });
    const productLinks = (site.products || []).map((p) => ({
        id: p.id,
        href: productHref(p),
        short: productShort(p),
        blurb: productIndustry(p),
        accent: productAccent(p),
        icon: productIcons[p.id] || productIcons.hospital,
    }));

    const [active, setActive] = useState(() => activeFromHash(home));
    const [open, setOpen] = useState(false);
    const [productsOpen, setProductsOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    const dropRef = useRef(null);

    useEffect(() => {
        setActive(activeFromHash(home));
        setProductsOpen(false);
    }, [home]);

    useEffect(() => {
        const onHash = () => setActive(activeFromHash(home));
        window.addEventListener('hashchange', onHash);
        return () => window.removeEventListener('hashchange', onHash);
    }, [home]);

    useEffect(() => {
        let ticking = false;
        const apply = () => {
            setScrolled(window.scrollY > 18);
            ticking = false;
        };
        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(apply);
        };
        apply();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    useEffect(() => {
        if (!home) return undefined;
        const idToLabel = {
            about: 'Who We Are',
            'what-we-do': 'Who We Are',
            process: 'Process',
            suite: 'Products',
            clients: 'Clients',
            contact: 'Contact',
        };
        const ids = Object.keys(idToLabel);
        const seen = new Map();
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    seen.set(entry.target.id, entry.isIntersecting && entry.intersectionRatio > 0);
                });
                const current = ids.find((id) => seen.get(id));
                if (current) setActive(idToLabel[current]);
            },
            { rootMargin: '-28% 0px -55% 0px', threshold: [0, 0.15, 0.4] },
        );
        ids.forEach((id) => {
            const node = document.getElementById(id);
            if (node) observer.observe(node);
        });
        return () => observer.disconnect();
    }, [home]);

    useEffect(() => {
        document.body.classList.toggle('nav-lock', open);
        return () => document.body.classList.remove('nav-lock');
    }, [open]);

    useEffect(() => {
        if (!open) setProductsOpen(false);
    }, [open]);

    useEffect(() => {
        const onResize = () => {
            if (window.innerWidth > 1023) {
                setOpen(false);
                setProductsOpen(false);
            }
        };
        window.addEventListener('resize', onResize);
        return () => window.removeEventListener('resize', onResize);
    }, []);

    useEffect(() => {
        const onPointer = (event) => {
            if (!navRef.current?.contains(event.target)) {
                setProductsOpen(false);
                if (window.innerWidth <= 1023) setOpen(false);
                return;
            }
            if (productsOpen && dropRef.current && !dropRef.current.contains(event.target)) {
                setProductsOpen(false);
            }
        };
        const onKey = (event) => {
            if (event.key !== 'Escape') return;
            if (productsOpen) {
                setProductsOpen(false);
                return;
            }
            if (open) setOpen(false);
        };
        document.addEventListener('pointerdown', onPointer);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('pointerdown', onPointer);
            document.removeEventListener('keydown', onKey);
        };
    }, [open, productsOpen]);

    useEffect(() => {
        const root = navRef.current;
        if (!root) return undefined;

        // Keep entrance motion on desktop only — mobile drawer must stay fully opaque/aligned.
        if (window.matchMedia('(max-width: 1023px)').matches) {
            gsap.set(root.querySelectorAll('.vrx-nav__brand, .vrx-nav__list > li, .vrx-nav__cta, .vrx-nav__beam'), {
                clearProps: 'all',
            });
            return undefined;
        }

        const beam = root.querySelector('.vrx-nav__beam');
        const parts = root.querySelectorAll('.vrx-nav__brand, .vrx-nav__list > li, .vrx-nav__cta');
        const targets = [...parts, beam].filter(Boolean);
        const reset = () => {
            targets.forEach((el) => {
                if (el?.isConnected) gsap.set(el, { clearProps: 'all' });
            });
        };

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced) {
            reset();
            return reset;
        }

        gsap.set(parts, { y: -8, opacity: 0 });
        if (beam) gsap.set(beam, { scaleX: 0, transformOrigin: 'left center' });

        const tl = gsap.timeline({
            defaults: { ease: 'power2.out' },
            onComplete: reset,
        });
        tl.to(parts, { y: 0, opacity: 1, duration: 0.7, stagger: 0.03 }, 0.08);
        if (beam) tl.to(beam, { scaleX: 1, duration: 0.85, ease: 'power2.out' }, 0.2);

        return () => {
            tl.kill();
            reset();
        };
    }, [home]);

    const navigate = (href, label) => {
        setActive(label);
        setOpen(false);
        setProductsOpen(false);
        goTo(href);
    };

    const classes = [
        'vrx-nav',
        home ? 'vrx-nav--home' : 'vrx-nav--page',
        scrolled || !home ? 'is-scrolled' : '',
        open ? 'is-open' : '',
    ].filter(Boolean).join(' ');

    return (
        <nav ref={navRef} className={classes} aria-label="Primary">
            <div className="vrx-nav__glow" aria-hidden="true" />
            <div className="vrx-nav__inner">
                <div className="vrx-nav__mobile-top">
                    <a
                        className="vrx-nav__brand"
                        href="#/"
                        aria-label={`${brand} IT Solution`}
                        onClick={(event) => {
                            event.preventDefault();
                            setOpen(false);
                            setProductsOpen(false);
                            goTo(home ? '#home' : '#/');
                        }}
                    >
                        <img
                            className="vrx-nav__mark"
                            src="/images/bynnas-logo.png?v=13"
                            alt=""
                            width="40"
                            height="40"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                        />
                        <span className="vrx-nav__wordmark">
                            <strong>Bynnas</strong>
                            <em>IT Solution</em>
                        </span>
                    </a>
                    <button
                        type="button"
                        className="vrx-nav__toggle"
                        aria-expanded={open}
                        aria-controls="vrx-nav-panel"
                        aria-label={open ? 'Close menu' : 'Open menu'}
                        onClick={() => {
                            setOpen((v) => !v);
                            setProductsOpen(false);
                        }}
                    >
                        <span />
                        <span />
                        <span />
                    </button>
                </div>

                <ul id="vrx-nav-panel" className="vrx-nav__list">
                    {sectionLinks.map((item) => {
                        if (item.dropdown) {
                            return (
                                <li
                                    key={item.label}
                                    className={`vrx-nav__item vrx-nav__item--drop${productsOpen ? ' is-open' : ''}`}
                                    ref={dropRef}
                                >
                                    <button
                                        type="button"
                                        className={`vrx-nav__drop-btn${active === 'Products' || active === 'Our Solutions' ? ' is-active' : ''}`}
                                        aria-expanded={productsOpen}
                                        aria-haspopup="true"
                                        onClick={() => setProductsOpen((v) => !v)}
                                    >
                                        Products
                                        <svg viewBox="0 0 16 16" width="12" height="12" aria-hidden="true">
                                            <path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" />
                                        </svg>
                                    </button>
                                    <div className="vrx-nav__menu" role="menu">
                                        <a
                                            href="#suite"
                                            role="menuitem"
                                            className="vrx-nav__menu-all"
                                            onClick={(event) => {
                                                event.preventDefault();
                                                navigate('#suite', 'Products');
                                            }}
                                        >
                                            <span className="vrx-nav__menu-ico vrx-nav__menu-ico--all" aria-hidden="true">
                                                <svg viewBox="0 0 24 24">
                                                    <rect x="3" y="3" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" strokeWidth="1.6" />
                                                    <rect x="14" y="3" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" strokeWidth="1.6" />
                                                    <rect x="3" y="14" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" strokeWidth="1.6" />
                                                    <rect x="14" y="14" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" strokeWidth="1.6" />
                                                </svg>
                                            </span>
                                            <span className="vrx-nav__menu-copy">
                                                <strong>All products</strong>
                                                <span>Six live platforms in one suite</span>
                                            </span>
                                        </a>
                                        <div className="vrx-nav__menu-list">
                                            {productLinks.map((product) => (
                                                <a
                                                    key={product.href}
                                                    href={product.href}
                                                    role="menuitem"
                                                    style={{ '--pi': product.accent }}
                                                    onClick={(event) => {
                                                        event.preventDefault();
                                                        navigate(product.href, 'Products');
                                                    }}
                                                >
                                                    <span className="vrx-nav__menu-ico" aria-hidden="true">
                                                        {product.icon}
                                                    </span>
                                                    <span className="vrx-nav__menu-copy">
                                                        <strong>{product.short}</strong>
                                                        <span>{product.blurb}</span>
                                                    </span>
                                                </a>
                                            ))}
                                        </div>
                                    </div>
                                </li>
                            );
                        }

                        return (
                            <li key={item.label}>
                                <a
                                    href={item.href}
                                    className={active === item.label || (item.label === 'Who We Are' && (active === 'Who We Are' || active === 'What We Do')) ? 'is-active' : undefined}
                                    onClick={(event) => {
                                        event.preventDefault();
                                        navigate(item.href, item.label);
                                    }}
                                >
                                    {item.label}
                                </a>
                            </li>
                        );
                    })}
                </ul>
            </div>
            <span className="vrx-nav__beam" aria-hidden="true" />
        </nav>
    );
}
