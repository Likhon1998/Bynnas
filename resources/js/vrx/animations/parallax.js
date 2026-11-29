import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initParallax() {
    const heroMedia = document.querySelector('.hero-media__img');
    if (heroMedia) {
        gsap.to(heroMedia, {
            yPercent: 12,
            ease: 'none',
            scrollTrigger: {
                trigger: '.hero-banner',
                start: 'top top',
                end: 'bottom top',
                scrub: 0.7,
            },
        });
    }

    document.querySelectorAll('[data-parallax]').forEach((el) => {
        const speed = parseFloat(el.getAttribute('data-parallax')) || 0.1;
        gsap.to(el, {
            y: () => speed * 100,
            ease: 'none',
            scrollTrigger: {
                trigger: el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 0.85,
            },
        });
    });
}
