import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const mm = gsap.matchMedia();

mm.add('(prefers-reduced-motion: no-preference)', () => {
    // 1. Hero image reveal (hero text is animated in CSS so it never hides the LCP element)
    gsap.from('[data-hero-image]', {
        clipPath: 'inset(0 0 100% 0 round 1rem)', // image "unrolls" from top to bottom
        scale: 1.08,
        duration: 1.4,
        delay: 0.2,
        ease: 'power4.out',
    });

    // 2. Section headings and single elements
    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        gsap.from(el, {
            y: 60,
            autoAlpha: 0,
            duration: 1,
            ease: 'power3.out',
            scrollTrigger: {trigger: el, start: 'top 85%', once: true},
        });
    });

    // 3. Card groups: items appear one after another
    gsap.utils.toArray('[data-reveal-group]').forEach((group) => {
        gsap.from(group.querySelectorAll('[data-reveal-item]'), {
            y: 80,
            autoAlpha: 0,
            scale: 0.96,
            duration: 0.9,
            ease: 'power3.out',
            stagger: 0.15,
            scrollTrigger: {trigger: group, start: 'top 80%', once: true},
        });
    });

    // 4. Accent lines grow from left to right
    gsap.utils.toArray('[data-line]').forEach((line) => {
        gsap.from(line, {
            scaleX: 0,
            duration: 1.2,
            ease: 'power3.inOut',
            scrollTrigger: {trigger: line, start: 'top 85%', once: true},
        });
    });

    // 5. Counters: animate from 0 to the value in data-counter
    gsap.utils.toArray('[data-counter]').forEach((el) => {
        const raw = el.dataset.counter;
        const end = parseFloat(raw);
        const decimals = (raw.split('.')[1] || '').length; // 98.7 -> 1 decimal

        if (Number.isNaN(end)) {
            return; // not a number (e.g. "24/7") - leave as is
        }

        const counter = {value: 0};

        gsap.to(counter, {
            value: end,
            duration: 2,
            ease: 'power2.out',
            scrollTrigger: {trigger: el, start: 'top 90%', once: true},
            onUpdate: () => {
                el.textContent = counter.value.toFixed(decimals);
            },
        });
    });

    // 6. Elements sliding in from the side: data-reveal-x="-1" (left) or "1" (right)
    gsap.utils.toArray('[data-reveal-x]').forEach((el) => {
        gsap.from(el, {
            x: 80 * Number(el.dataset.revealX),
            autoAlpha: 0,
            duration: 1.1,
            ease: 'power3.out',
            scrollTrigger: {trigger: el, start: 'top 80%', once: true},
        });
    });
});

// Links like /#services opened from inner pages: ScrollTrigger's load-time refresh
// resets the native anchor jump, so jump again once that refresh has finished
const hashId = decodeURIComponent(location.hash.slice(1));
const hashTarget = hashId ? document.getElementById(hashId) : null;

if (hashTarget) {
    ScrollTrigger.addEventListener('refresh', function onFirstRefresh() {
        ScrollTrigger.removeEventListener('refresh', onFirstRefresh); // only once
        hashTarget.scrollIntoView({behavior: 'instant'}); // ignore scroll-smooth here
    });
}
