import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;
Alpine.start();

// Public Landing Page Interactive Motion Engine
document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReduced) {
        document.documentElement.classList.add('js-motion');
    }

    // 1. Scroll-triggered section & card reveals
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length > 0) {
        if (prefersReduced || !('IntersectionObserver' in window)) {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        } else {
            const revealObserver = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const delay = parseInt(el.dataset.revealDelay || '0', 10);
                        if (delay > 0) {
                            el.style.transitionDelay = `${delay}ms`;
                        }
                        el.classList.add('is-visible');
                        observer.unobserve(el);
                    });
                },
                { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
            );

            revealEls.forEach((el) => revealObserver.observe(el));
        }
    }

    // 2. Smooth count-up numbers for live parish & dashboard stats
    const counterEls = document.querySelectorAll('[data-counter]');
    if (counterEls.length > 0 && !prefersReduced && 'IntersectionObserver' in window) {
        const animateCounter = (el) => {
            const target = parseInt(el.dataset.target || '0', 10);
            const prefix = el.dataset.prefix || '';
            const suffix = el.dataset.suffix || '';
            if (isNaN(target) || target === 0) {
                el.textContent = `${prefix}0${suffix}`;
                return;
            }
            const duration = 1100;
            const startTime = performance.now();

            const tick = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(eased * target);
                const sign = current < 0 ? '-' : '';
                const formatted = Math.abs(current).toLocaleString('id-ID');
                el.textContent = `${sign}${prefix}${formatted}${suffix}`;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            };
            requestAnimationFrame(tick);
        };

        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.25 }
        );

        counterEls.forEach((el) => counterObserver.observe(el));
    }

    // 2b. Animated progress bars (e.g. BIDUK completion)
    const progressEls = document.querySelectorAll('[data-progress]');
    if (progressEls.length > 0) {
        if (prefersReduced || !('IntersectionObserver' in window)) {
            progressEls.forEach((el) => {
                el.style.width = `${el.dataset.progress || 0}%`;
            });
        } else {
            const progObserver = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        requestAnimationFrame(() => {
                            el.style.width = `${el.dataset.progress || 0}%`;
                        });
                        observer.unobserve(el);
                    });
                },
                { threshold: 0.2 }
            );
            progressEls.forEach((el) => progObserver.observe(el));
        }
    }

    // 3. Reading progress bar, subtle hero parallax, and scroll-spy nav highlight
    const progressBar = document.getElementById('scroll-progress');
    const heroBg = document.querySelector('[data-hero-parallax]');
    const navLinks = document.querySelectorAll('[data-nav-section]');
    const sections = Array.from(navLinks)
        .map((link) => document.getElementById(link.dataset.navSection))
        .filter(Boolean);

    let ticking = false;
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            const scrollY = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;

            if (progressBar && docHeight > 0) {
                const ratio = Math.min(Math.max(scrollY / docHeight, 0), 1);
                progressBar.style.transform = `scaleX(${ratio})`;
            }

            if (heroBg && !prefersReduced && scrollY < 900) {
                heroBg.style.transform = `translate3d(0, ${scrollY * 0.18}px, 0)`;
            }

            if (sections.length > 0) {
                const offset = scrollY + 140;
                let activeId = sections[0].id;
                sections.forEach((sec) => {
                    if (sec.offsetTop <= offset) {
                        activeId = sec.id;
                    }
                });
                navLinks.forEach((link) => {
                    link.classList.toggle('is-active', link.dataset.navSection === activeId);
                });
            }

            ticking = false;
        });
    };

    if (progressBar || heroBg || navLinks.length > 0) {
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }
});
