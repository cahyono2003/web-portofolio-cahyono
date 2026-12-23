(() => {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------------------------------------------
       Helper: Pad number to 2 digits
       ------------------------------------------------------------------ */
    const pad2 = (n) => String(n).padStart(2, '0');

    /* ------------------------------------------------------------------
       1. Toast Notification
       ------------------------------------------------------------------ */
    const toastEl = document.getElementById('toast');
    let toastTimer = null;

    function showToast(message) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toastEl.classList.remove('is-show');
        }, 2600);
    }

    /* ------------------------------------------------------------------
       2. Mobile Menu Drawer
       ------------------------------------------------------------------ */
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    function setMobileMenu(open) {
        if (!menuToggle || !mobileMenu) return;
        menuToggle.classList.toggle('is-open', open);
        mobileMenu.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', String(open));
    }

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.contains('is-open');
            setMobileMenu(!isOpen);
        });

        mobileMenu.querySelectorAll('[data-mobile-link]').forEach((link) => {
            link.addEventListener('click', () => setMobileMenu(false));
        });
    }

    /* ------------------------------------------------------------------
       3. Scroll Reveal Animations (IntersectionObserver)
       ------------------------------------------------------------------ */
    const revealEls = document.querySelectorAll('[data-reveal]');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -48px 0px',
            }
        );

        revealEls.forEach((el) => revealObserver.observe(el));
    }

    /* ------------------------------------------------------------------
       4. Scroll Progress Bar, Header State, Parallax & Timeline Spine
       ------------------------------------------------------------------ */
    const siteHeader = document.getElementById('siteHeader');
    const progressBar = document.getElementById('scrollProgressBar');
    const backToTopBtn = document.getElementById('backToTop');
    const parallaxEls = document.querySelectorAll('[data-parallax]');
    const timeline = document.getElementById('experienceTimeline');
    const timelineSpine = document.getElementById('timelineSpine');

    let ticking = false;

    function updateScrollEffects() {
        const scrollY = window.scrollY || window.pageYOffset;
        const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const progress = Math.min(1, Math.max(0, scrollY / maxScroll));

        if (progressBar) {
            progressBar.style.transform = `scaleX(${progress.toFixed(4)})`;
        }

        if (siteHeader) {
            siteHeader.classList.toggle('is-scrolled', scrollY > 18);
        }

        if (backToTopBtn) {
            backToTopBtn.classList.toggle('is-visible', scrollY > 320);
        }

        if (!prefersReducedMotion) {
            const vh = window.innerHeight;
            parallaxEls.forEach((el) => {
                const factor = parseFloat(el.getAttribute('data-parallax')) || 0;
                const rect = el.getBoundingClientRect();
                const centerOffset = rect.top + rect.height * 0.5 - vh * 0.5;
                const shift = centerOffset * factor;
                el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)`;
            });
        }

        if (timeline && timelineSpine) {
            const rect = timeline.getBoundingClientRect();
            const vh = window.innerHeight;
            const start = vh * 0.78;
            const end = rect.height + vh * 0.2;
            const ratio = Math.min(1, Math.max(0, (start - rect.top) / Math.max(1, end)));
            timelineSpine.style.transform = `scaleY(${ratio.toFixed(4)})`;
        }

        ticking = false;
    }

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                requestAnimationFrame(updateScrollEffects);
                ticking = true;
            }
        },
        { passive: true }
    );
    window.addEventListener('resize', updateScrollEffects, { passive: true });
    updateScrollEffects();

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    }

    /* ------------------------------------------------------------------
       5. Active Section Observer (Header Links)
       ------------------------------------------------------------------ */
    const sections = document.querySelectorAll('[data-section]');
    const navLinks = document.querySelectorAll('[data-nav-link]');

    if ('IntersectionObserver' in window && sections.length) {
        const sectionObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.getAttribute('data-section');

                    navLinks.forEach((link) => {
                        link.classList.toggle('is-active', link.getAttribute('data-nav-link') === id);
                    });
                });
            },
            {
                rootMargin: '-42% 0px -48% 0px',
                threshold: 0,
            }
        );

        sections.forEach((sec) => sectionObserver.observe(sec));
    }

    /* ------------------------------------------------------------------
       6. Sliding Indicator Helper (for Filter & Skill Tabs)
       ------------------------------------------------------------------ */
    function positionIndicator(container, indicator, activeBtn) {
        if (!container || !indicator || !activeBtn) return;
        const cRect = container.getBoundingClientRect();
        const bRect = activeBtn.getBoundingClientRect();
        const offsetX = bRect.left - cRect.left - 4;
        indicator.style.width = `${bRect.width}px`;
        indicator.style.transform = `translate3d(${offsetX}px, 0, 0)`;
    }

    /* ------------------------------------------------------------------
       7. Interactive Horizontal Project Slider ("Karya Pilihan")
       ------------------------------------------------------------------ */
    const sliderViewport = document.getElementById('sliderViewport');
    const sliderTrack = document.getElementById('sliderTrack');
    const slides = Array.from(document.querySelectorAll('[data-slide]'));
    const slidePrev = document.getElementById('slidePrev');
    const slideNext = document.getElementById('slideNext');
    const slideCurrentEl = document.getElementById('slideCurrent');
    const slideTotalEl = document.getElementById('slideTotal');

    let currentIndex = 0;

    function animateOdometer(newNum) {
        if (!slideCurrentEl) return;
        const formatted = pad2(newNum);
        if (slideCurrentEl.textContent === formatted) return;

        if (prefersReducedMotion) {
            slideCurrentEl.textContent = formatted;
            return;
        }

        slideCurrentEl.classList.add('is-leaving');
        setTimeout(() => {
            slideCurrentEl.textContent = formatted;
            slideCurrentEl.classList.remove('is-leaving');
            slideCurrentEl.classList.add('is-entering');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    slideCurrentEl.classList.remove('is-entering');
                });
            });
        }, 160);
    }

    function goToSlide(idx) {
        if (!sliderTrack || !slides.length) return;
        const count = slides.length;
        currentIndex = ((idx % count) + count) % count;

        sliderTrack.style.transform = `translate3d(${-currentIndex * 100}%, 0, 0)`;

        slides.forEach((slide, i) => {
            slide.classList.toggle('is-active', i === currentIndex);
        });

        animateOdometer(currentIndex + 1);
        if (slideTotalEl) slideTotalEl.textContent = pad2(count);

        const disableArrows = count <= 1;
        if (slidePrev) slidePrev.disabled = disableArrows;
        if (slideNext) slideNext.disabled = disableArrows;
    }

    if (slidePrev) {
        slidePrev.addEventListener('click', () => goToSlide(currentIndex - 1));
    }
    if (slideNext) {
        slideNext.addEventListener('click', () => goToSlide(currentIndex + 1));
    }

    // Keyboard navigation on slider viewport
    if (sliderViewport) {
        sliderViewport.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                goToSlide(currentIndex + 1);
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                goToSlide(currentIndex - 1);
            }
        });
    }

    // Initialize slider
    goToSlide(0);

    /* ------------------------------------------------------------------
       8. Skills Tabs with Sliding Indicator
       ------------------------------------------------------------------ */
    const skillTabsWrap = document.querySelector('.skill-tabs');
    const skillIndicator = document.getElementById('skillIndicator');
    const skillTabs = Array.from(document.querySelectorAll('[data-skill-tab]'));
    const skillPanels = Array.from(document.querySelectorAll('[data-skill-panel]'));

    skillTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-skill-tab');

            skillTabs.forEach((t) => {
                const active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', String(active));
            });

            skillPanels.forEach((panel) => {
                panel.classList.toggle('is-active', panel.getAttribute('data-skill-panel') === target);
            });

            positionIndicator(skillTabsWrap, skillIndicator, tab);
        });
    });

    const activeSkillTab = skillTabs.find((t) => t.classList.contains('is-active'));
    requestAnimationFrame(() => positionIndicator(skillTabsWrap, skillIndicator, activeSkillTab));

    // Reposition tab indicator on resize & font load
    const syncIndicators = () => {
        positionIndicator(skillTabsWrap, skillIndicator, skillTabs.find((t) => t.classList.contains('is-active')));
    };
    window.addEventListener('resize', syncIndicators, { passive: true });
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(syncIndicators);
    }

    /* ------------------------------------------------------------------
       9. Case Study Slide-Over Drawer
       ------------------------------------------------------------------ */
    const drawer = document.getElementById('projectDrawer');
    const drawerBackdrop = document.getElementById('drawerBackdrop');
    const drawerClose = document.getElementById('drawerClose');
    let lastTriggerEl = null;

    function openDrawer(project, triggerEl) {
        if (!drawer || !drawerBackdrop || !project) return;
        lastTriggerEl = triggerEl || null;

        document.getElementById('drawerIndex').textContent = `${project.index} / ${project.category_label}`;
        document.getElementById('drawerTitle').textContent = project.title;
        document.getElementById('drawerSubtitle').textContent = project.subtitle;
        document.getElementById('drawerCompany').textContent = project.company;
        document.getElementById('drawerPeriod').textContent = project.period;
        document.getElementById('drawerCategory').textContent = project.category_label;
        document.getElementById('drawerDomain').textContent = project.domain;
        document.getElementById('drawerDesc').textContent = project.overview || project.description;

        const featList = document.getElementById('drawerFeatures');
        featList.innerHTML = '';
        (project.features || []).forEach((feat) => {
            const li = document.createElement('li');
            li.textContent = feat;
            featList.appendChild(li);
        });

        const rolesWrap = document.getElementById('drawerRoles');
        rolesWrap.innerHTML = '';
        (project.roles || []).forEach((role) => {
            const chip = document.createElement('span');
            chip.className = 'drawer__chip';
            chip.textContent = role;
            rolesWrap.appendChild(chip);
        });

        drawer.classList.add('is-open');
        drawerBackdrop.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        drawerBackdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('drawer-open');
        drawerClose?.focus();
    }

    function closeDrawer() {
        if (!drawer || !drawerBackdrop) return;
        drawer.classList.remove('is-open');
        drawerBackdrop.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        drawerBackdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('drawer-open');
        lastTriggerEl?.focus();
    }

    document.querySelectorAll('[data-open-drawer]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const slide = btn.closest('[data-slide]');
            const raw = slide?.getAttribute('data-project');
            if (!raw) return;
            try {
                const project = JSON.parse(raw);
                openDrawer(project, btn);
            } catch {
                // Ignore malformed JSON silently
            }
        });
    });

    drawerClose?.addEventListener('click', closeDrawer);
    drawerBackdrop?.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (drawer?.classList.contains('is-open')) {
                closeDrawer();
            } else if (mobileMenu?.classList.contains('is-open')) {
                setMobileMenu(false);
            }
        }
    });

    /* ------------------------------------------------------------------
       10. Copy-to-Clipboard with Graceful Fallback
       ------------------------------------------------------------------ */
    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise((resolve, reject) => {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try {
                document.execCommand('copy');
                resolve();
            } catch (err) {
                reject(err);
            } finally {
                ta.remove();
            }
        });
    }

    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const value = btn.getAttribute('data-copy');
            const label = btn.getAttribute('data-copy-label') || 'Text';
            if (!value) return;
            copyText(value)
                .then(() => showToast(`${label} copied: ${value}`))
                .catch(() => showToast(`Failed to copy ${label}`));
        });
    });
})();
