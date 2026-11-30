import gsap from 'gsap';

export function playHeroIntro(root) {
    if (!root) return () => {};

    const title = root.querySelector('.hero-title');
    const subline = root.querySelector('.hero-subline');
    const media = root.querySelector('.hero-media__img');
    const veil = root.querySelector('.hero-media__veil');
    const targets = [title, subline, media, veil].filter(Boolean);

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

    if (title) gsap.set(title, { y: 22, opacity: 0 });
    if (subline) gsap.set(subline, { y: 14, opacity: 0 });
    if (media) gsap.set(media, { scale: 1.05, transformOrigin: '50% 40%' });
    if (veil) gsap.set(veil, { opacity: 0.35 });

    const tl = gsap.timeline({
        defaults: { ease: 'power3.out' },
        onComplete: reset,
    });

    if (media) tl.to(media, { scale: 1, duration: 1.2 }, 0);
    if (veil) tl.to(veil, { opacity: 1, duration: 0.8 }, 0.05);
    if (title) tl.to(title, { y: 0, opacity: 1, duration: 0.7 }, 0.18);
    if (subline) tl.to(subline, { y: 0, opacity: 1, duration: 0.6 }, 0.36);

    return () => {
        tl.kill();
        reset();
    };
}
