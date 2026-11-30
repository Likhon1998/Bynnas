import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

function reveal(targets, options = {}) {
    const els = gsap.utils.toArray(targets).filter(Boolean);
    if (!els.length) return;

    const { scrollTrigger: st = {}, y = 28, ...rest } = options;

    gsap.fromTo(
        els,
        { opacity: 0, y },
        {
            opacity: 1,
            y: 0,
            duration: 0.85,
            ease: 'power3.out',
            stagger: 0.09,
            immediateRender: false,
            clearProps: 'opacity,transform',
            ...rest,
            scrollTrigger: {
                start: 'top 88%',
                once: true,
                toggleActions: 'play none none none',
                ...st,
            },
        },
    );
}

function animateCounters(scope) {
    const values = scope.querySelectorAll('.achieve-value');
    values.forEach((el) => {
        const raw = (el.textContent || '').trim();
        if (raw.includes('/')) return;

        const match = raw.match(/^([\d,]+(?:\.\d+)?)(.*)$/);
        if (!match) return;

        const end = parseFloat(match[1].replace(/,/g, ''));
        const suffix = match[2] || '';
        if (!Number.isFinite(end)) return;

        const decimals = String(match[1]).includes('.') ? 1 : 0;
        const state = { val: 0 };
        gsap.to(state, {
            val: end,
            duration: 1.45,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
            onUpdate: () => {
                const n = state.val.toFixed(decimals);
                const formatted = decimals ? n : Number(n).toLocaleString('en-US');
                el.textContent = `${formatted}${suffix}`;
            },
        });
    });
}

export function initScrollAnimations() {
    ScrollTrigger.getAll().forEach((t) => t.kill());

    reveal('.suite__header > *', {
        scrollTrigger: { trigger: '.suite', start: 'top 82%' },
        y: 22,
    });

    reveal('.suite-pillar', {
        scrollTrigger: { trigger: '.suite-pillars', start: 'top 86%' },
        y: 24,
        stagger: 0.05,
        duration: 0.75,
    });

    reveal('.value__title, .value__lead', {
        scrollTrigger: { trigger: '.value', start: 'top 80%' },
        y: 22,
    });

    reveal('.value-card', {
        scrollTrigger: { trigger: '.value__flow, .value__grid', start: 'top 88%' },
        y: 20,
        stagger: 0.07,
    });

    gsap.fromTo(
        '.value__media-img',
        { scale: 1.08 },
        {
            scale: 1,
            duration: 1.2,
            ease: 'power2.out',
            immediateRender: false,
            clearProps: 'transform',
            scrollTrigger: {
                trigger: '.value',
                start: 'top 82%',
                once: true,
            },
        },
    );

    reveal('.about-story__text > *', {
        scrollTrigger: { trigger: '.about-story', start: 'top 84%' },
        y: 20,
    });

    reveal('.about-story__video, .about-story__stats', {
        scrollTrigger: { trigger: '.about-story', start: 'top 78%' },
        y: 24,
        stagger: 0.1,
    });

    reveal('.process-copy > *', {
        scrollTrigger: { trigger: '.process', start: 'top 84%' },
    });

    reveal('.process-step', {
        scrollTrigger: { trigger: '.process', start: 'top 78%' },
        y: 26,
        stagger: 0.08,
    });

    reveal('.our-clients__copy > *', {
        scrollTrigger: { trigger: '.our-clients', start: 'top 86%' },
        y: 18,
    });

    reveal('.clients__head > *', {
        scrollTrigger: { trigger: '.clients', start: 'top 86%' },
    });

    reveal('.tcard', {
        scrollTrigger: { trigger: '.clients', start: 'top 82%' },
        y: 22,
        stagger: 0.08,
    });

    reveal('.footer__inner > *', {
        scrollTrigger: { trigger: '.footer', start: 'top 94%' },
        y: 14,
        duration: 0.6,
    });

    requestAnimationFrame(() => ScrollTrigger.refresh());
}
