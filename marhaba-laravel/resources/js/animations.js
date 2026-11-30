import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function whenFontsReady(cb) {
    const fallback = new Promise((resolve) => setTimeout(resolve, 350));
    const ready = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();
    Promise.race([ready, fallback]).then(() => {
        requestAnimationFrame(() => requestAnimationFrame(cb));
    });
}

function startHeroFloat() {
    document.querySelectorAll('[data-hero-float]').forEach((el) => {
        const idx = Number(el.getAttribute('data-hero-float')) || 1;
        const yShift = idx === 2 ? 10 : -10;
        const duration = 2.8 + idx * 0.3;
        gsap.to(el, {
            y: yShift,
            rotationZ: 0.01,
            duration,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
            force3D: true,
            delay: (idx - 1) * 0.25,
        });
    });
}

function playHeroEntrance() {
    const heroStaggers = document.querySelectorAll('[data-hero-stagger]');
    const heroCards = document.querySelectorAll('[data-hero-card]');
    if (heroStaggers.length === 0 && heroCards.length === 0) return;

    const tl = gsap.timeline({
        defaults: { ease: 'power3.out', force3D: true },
        onComplete: startHeroFloat,
    });
    if (heroStaggers.length > 0) {
        tl.fromTo(
            heroStaggers,
            { y: 24, opacity: 0, rotationZ: 0.01 },
            {
                y: 0,
                opacity: 1,
                rotationZ: 0,
                duration: 0.75,
                stagger: 0.1,
                clearProps: 'transform,opacity',
            }
        );
    }
    if (heroCards.length > 0) {
        tl.fromTo(
            heroCards,
            { y: 28, opacity: 0, rotationZ: 0.01 },
            {
                y: 0,
                opacity: 1,
                rotationZ: 0,
                duration: 0.9,
                stagger: 0.12,
                clearProps: 'opacity',
            },
            heroStaggers.length > 0 ? '-=0.45' : 0
        );
    }
}

export function initAnimations() {
    if (prefersReducedMotion()) return;

    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        // 1. Scroll progress bar at top of viewport
        const progressEl = document.getElementById('scroll-progress-bar');
        if (progressEl) {
            gsap.to(progressEl, {
                scaleX: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: document.documentElement,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.15,
                },
            });
        }

        // 2. Luxury Silk-Curtain Intro ("Grand Atelier Reveal") -> Hero hand-off
        const introEl = document.getElementById('mk-intro-curtain');
        const introVisible = introEl && window.getComputedStyle(introEl).display !== 'none';

        if (introVisible) {
            try {
                sessionStorage.setItem('mk_intro_seen', '1');
            } catch {
                // Ignore storage errors in restricted browsing modes
            }

            document.body.classList.add('overflow-hidden');

            const heroStaggers = document.querySelectorAll('[data-hero-stagger]');
            const heroCards = document.querySelectorAll('[data-hero-card]');
            gsap.set([heroStaggers, heroCards], { opacity: 0 });

            const introLogo = introEl.querySelector('[data-intro-logo]');
            const introTitle = introEl.querySelector('[data-intro-title]');
            const introRule = introEl.querySelector('[data-intro-rule]');
            const introSub = introEl.querySelector('[data-intro-sub]');
            const introHint = introEl.querySelector('[data-intro-hint]');
            const introCenter = introEl.querySelector('[data-intro-center]');
            const introSeam = introEl.querySelector('[data-intro-seam]');
            const introChrome = introEl.querySelectorAll('[data-intro-chrome]');
            const introLeft = introEl.querySelector('[data-intro-left]');
            const introRight = introEl.querySelector('[data-intro-right]');

            // Hide intro elements cleanly until webfonts & GPU layers are ready
            gsap.set([introLogo, introTitle, introRule, introSub, introHint], { opacity: 0 });

            let heroStarted = false;
            const triggerHeroOnce = () => {
                if (heroStarted) return;
                heroStarted = true;
                playHeroEntrance();
            };

            const finishIntro = () => {
                document.body.classList.remove('overflow-hidden');
                introEl.style.display = 'none';
                triggerHeroOnce();
                ScrollTrigger.refresh();
            };

            whenFontsReady(() => {
                const introTl = gsap.timeline({ onComplete: finishIntro });

                introTl
                    .fromTo(
                        introLogo,
                        { y: 14, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.7, ease: 'power3.out', force3D: true }
                    )
                    .fromTo(
                        introTitle,
                        { y: 28, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.75, ease: 'power3.out', force3D: true },
                        '-=0.35'
                    )
                    .fromTo(
                        introRule,
                        { scaleX: 0, opacity: 0 },
                        { scaleX: 1, opacity: 1, duration: 0.7, ease: 'power2.inOut', force3D: true },
                        '-=0.4'
                    )
                    .fromTo(
                        [introSub, introHint],
                        { y: 12, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.55, stagger: 0.12, ease: 'power2.out', force3D: true },
                        '-=0.35'
                    )
                    // Calm luxury dwell so visitors can read every line effortlessly
                    .to({}, { duration: 1.15 })
                    .addLabel('parting')
                    .to(
                        introCenter,
                        { y: -10, opacity: 0, duration: 0.45, ease: 'power2.inOut', force3D: true },
                        'parting'
                    )
                    .to(
                        [introSeam, ...introChrome],
                        { opacity: 0, duration: 0.4, ease: 'power2.inOut' },
                        'parting'
                    )
                    .to(
                        introLeft,
                        { xPercent: -100, duration: 1.05, ease: 'expo.inOut', force3D: true },
                        'parting+=0.2'
                    )
                    .to(
                        introRight,
                        { xPercent: 100, duration: 1.05, ease: 'expo.inOut', force3D: true },
                        'parting+=0.2'
                    )
                    .add(triggerHeroOnce, 'parting+=0.55');

                const skipIntro = () => {
                    if (introTl.time() < introTl.labels.parting) {
                        introTl.play('parting');
                    }
                };

                introEl.addEventListener('click', skipIntro, { once: true });
                const onEsc = (e) => {
                    if (e.key === 'Escape') {
                        skipIntro();
                        window.removeEventListener('keydown', onEsc);
                    }
                };
                window.addEventListener('keydown', onEsc);
            });
        } else {
            whenFontsReady(() => playHeroEntrance());
        }

        // 3. Gentle parallax on hero backdrop photo
        const heroBg = document.querySelector('[data-hero-bg]');
        const heroSection = document.getElementById('top');
        if (heroBg && heroSection) {
            gsap.to(heroBg, {
                yPercent: 8,
                ease: 'none',
                force3D: true,
                scrollTrigger: {
                    trigger: heroSection,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 0.5,
                },
            });
        }

        // 5. Single-element scroll reveals (no scale on text containers -> sharp antialiasing)
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            gsap.from(el, {
                y: 22,
                opacity: 0,
                duration: 0.65,
                ease: 'power2.out',
                force3D: true,
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            });
        });

        // 6. Staggered grid / group scroll reveals
        document.querySelectorAll('[data-reveal-group]').forEach((group) => {
            const items = group.querySelectorAll('[data-reveal-item]');
            if (items.length === 0) return;

            gsap.from(items, {
                y: 20,
                opacity: 0,
                duration: 0.55,
                stagger: 0.07,
                ease: 'power2.out',
                force3D: true,
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 88%',
                    once: true,
                },
            });
        });

        // 7. Initial catalog grid reveal
        const catalogGrid = document.getElementById('catalog-grid');
        if (catalogGrid) {
            const visibleCards = Array.from(catalogGrid.querySelectorAll('[data-product-card]')).filter(
                (el) => !el.classList.contains('hidden')
            );
            if (visibleCards.length > 0) {
                gsap.from(visibleCards, {
                    y: 18,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.05,
                    ease: 'power2.out',
                    force3D: true,
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: catalogGrid,
                        start: 'top 88%',
                        once: true,
                    },
                });
            }
        }

        // 8. Scroll-spy active nav links
        const sectionIds = ['top', 'katalog', 'reseller', 'bantu-pilih', 'galeri-ig', 'showroom'];
        sectionIds.forEach((id) => {
            const section = document.getElementById(id);
            if (!section) return;
            ScrollTrigger.create({
                trigger: section,
                start: 'top 45%',
                end: 'bottom 45%',
                onToggle: ({ isActive }) => {
                    if (!isActive) return;
                    document.querySelectorAll('[data-nav-target]').forEach((link) => {
                        const match = link.getAttribute('data-nav-target') === id;
                        link.classList.toggle('text-[#0000FE]', match);
                        link.classList.toggle('font-extrabold', match);
                    });
                },
            });
        });
    });
}

export function animatePriceFlip(elements) {
    if (prefersReducedMotion() || !elements || elements.length === 0) return;
    gsap.fromTo(
        elements,
        { y: -4, color: '#0000FE' },
        {
            y: 0,
            color: '#050A24',
            duration: 0.35,
            stagger: 0.02,
            ease: 'power2.out',
            force3D: true,
            clearProps: 'transform,color',
        }
    );
}

export function animateCardsReveal(elements) {
    if (prefersReducedMotion() || !elements || elements.length === 0) return;
    gsap.fromTo(
        elements,
        { y: 16, opacity: 0 },
        {
            y: 0,
            opacity: 1,
            duration: 0.38,
            stagger: 0.04,
            ease: 'power2.out',
            force3D: true,
            clearProps: 'transform,opacity',
        }
    );
}

export function animateModalOpen(modalEl) {
    if (prefersReducedMotion() || !modalEl) return;
    const panel = modalEl.querySelector('[data-modal-panel]');
    gsap.fromTo(modalEl, { opacity: 0 }, { opacity: 1, duration: 0.22, ease: 'power1.out', clearProps: 'opacity' });
    if (panel) {
        gsap.fromTo(
            panel,
            { y: 36, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.34, ease: 'power3.out', force3D: true, clearProps: 'transform,opacity' }
        );
    }
}

export function animateTotalPulse(el) {
    if (prefersReducedMotion() || !el) return;
    gsap.fromTo(
        el,
        { color: '#0000FE' },
        { color: '#06135E', duration: 0.35, ease: 'power2.out', clearProps: 'color' }
    );
}

export function refreshScrollTriggers() {
    ScrollTrigger.refresh();
}
