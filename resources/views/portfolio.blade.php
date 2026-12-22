<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile['name'] }} — {{ $profile['role'] }}</title>
    <meta name="description" content="Portfolio of {{ $profile['name'] }}, a {{ $profile['role'] }} from {{ $profile['location'] }}. Experienced in Kotlin, Flutter, Laravel, and React.">
    <meta name="theme-color" content="#f4f1ea">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
</head>
<body>
    <a class="skip-link" href="#about">Skip to main content</a>
    <div class="grain-overlay" aria-hidden="true"></div>

    <!-- Scroll Progress Hairline -->
    <div class="scroll-progress" aria-hidden="true">
        <div class="scroll-progress__bar" id="scrollProgressBar"></div>
    </div>

    <!-- Site Header -->
    <header class="site-header" id="siteHeader">
        <div class="container site-header__inner">
            <nav class="nav-links" aria-label="Primary navigation">
                <a href="#about" class="nav-link is-active" data-nav-link="about">About</a>
                <a href="#work" class="nav-link" data-nav-link="work">Project</a>
                <a href="#experience" class="nav-link" data-nav-link="experience">Experience</a>
                <a href="#skills" class="nav-link" data-nav-link="skills">Skills</a>
                <a href="#contact" class="nav-link" data-nav-link="contact">Contact</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('cv.download') }}" class="btn btn--outline btn--sm btn--desktop">
                    <span>Download CV</span>
                    <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M8 2.5V10.5M8 10.5L4.75 7.25M8 10.5L11.25 7.25M2.75 13H13.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"/>
                    </svg>
                </a>
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobileMenu">
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <nav class="mobile-menu" id="mobileMenu" aria-label="Mobile navigation">
        <a href="#about" data-mobile-link>About <span>01</span></a>
        <a href="#work" data-mobile-link>Project <span>02</span></a>
        <a href="#experience" data-mobile-link>Experience <span>03</span></a>
        <a href="#skills" data-mobile-link>Skills <span>04</span></a>
        <a href="#contact" data-mobile-link>Contact <span>05</span></a>
        <div style="padding-top: 1rem;">
            <a href="{{ route('cv.download') }}" class="btn btn--primary" style="width:100%;">Download CV (PDF)</a>
        </div>
    </nav>

    <main>
        <!-- ================================================================
             01 / ABOUT & HERO
             ================================================================ -->
        <section id="about" class="hero" data-section="about" data-theme="light">
            <div class="container hero__grid">
                <div class="hero__content">
                    <h1 class="hero__title" data-reveal="clip">
                        <span class="line-mask">
                            <span class="line-mask__inner" style="transition-delay: 60ms;">Building mobile</span>
                        </span>
                        <span class="line-mask">
                            <span class="line-mask__inner" style="transition-delay: 150ms;"><span class="serif-italic">&amp; web</span> apps</span>
                        </span>
                        <span class="line-mask">
                            <span class="line-mask__inner" style="transition-delay: 240ms;">built for real work.</span>
                        </span>
                    </h1>

                    <p class="hero__summary" data-reveal style="--delay: 180ms;">
                        {{ $profile['summary'] }}
                    </p>

                    <div class="hero__actions" data-reveal style="--delay: 250ms;">
                        <a href="#work" class="btn btn--primary">
                            <span>View Project</span>
                            <svg class="btn__arrow" width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3 8H13M13 8L8.5 3.5M13 8L8.5 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="hero__portrait-col" data-parallax="0.06">
                    <div class="portrait-frame" data-reveal="scale" style="--delay: 140ms;">
                        <div class="portrait-frame__plate" aria-hidden="true" data-parallax="-0.04"></div>
                        <div class="portrait-frame__window">
                            <img
                                src="{{ asset('images/cahyono.jpg') }}"
                                alt="Portrait of {{ $profile['name'] }}"
                                class="portrait-frame__img"
                                width="360"
                                height="450"
                                loading="eager"
                            >
                            <div class="portrait-frame__tag">
                                <span class="portrait-frame__name">{{ $profile['name'] }}</span>
                                <span class="portrait-frame__meta">{{ $profile['handle'] }}</span>
                            </div>
                        </div>
                        <div class="portrait-caption">
                            <span>Informatics Engineering</span>
                            <span>Polindra ’24</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kinetic Tech Marquee Band -->
        <div class="ticker" aria-hidden="true">
            <div class="ticker__track" id="tickerTrack">
                <div class="ticker__group">
                    @foreach($tickerItems as $item)
                        <span class="ticker__item">{{ $item }}</span>
                    @endforeach
                </div>
                <div class="ticker__group">
                    @foreach($tickerItems as $item)
                        <span class="ticker__item">{{ $item }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ================================================================
             02 / SELECTED WORK — SLIDER
             ================================================================ -->
        <section id="work" class="works" data-section="work" data-theme="dark">
            <div class="works__watermark" aria-hidden="true" data-parallax="-0.09">Project</div>

            <div class="container">
                <div class="works__top" data-reveal>
                    <div>
                        <h2 class="works__heading">Project</h2>
                    </div>

                    <div class="works__controls-top">
                        <div class="slider-nav">
                            <div class="slider-counter" aria-live="polite">
                                <span class="odometer"><span class="odometer__value" id="slideCurrent">01</span></span>
                                <span>/</span>
                                <span id="slideTotal">{{ str_pad((string) count($projects), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slider with Left/Right Edge Arrow Buttons -->
                <div class="slider-shell" data-reveal style="--delay: 120ms;">
                    <button type="button" class="side-arrow side-arrow--prev" id="slidePrev" aria-label="Previous project">
                        <svg width="20" height="20" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M10.5 3L5.5 8L10.5 13" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                        </svg>
                    </button>

                    <div class="slider-viewport" id="sliderViewport" tabindex="0" aria-label="Cahyono project slider. Click left or right arrows to navigate.">
                        <div class="slider-track" id="sliderTrack">
                            @foreach($projects as $i => $project)
                                <article
                                    class="slide {{ $i === 0 ? 'is-active' : '' }}"
                                    data-slide
                                    data-category="{{ $project['category'] }}"
                                    data-project='@json($project)'
                                >
                                    <div class="slide__info">
                                        <div class="slide__meta-row">
                                            <span class="slide__idx">{{ $project['index'] }}</span>
                                            <span>{{ $project['category_label'] }}</span>
                                            <span>·</span>
                                            <span>{{ $project['domain'] }}</span>
                                        </div>

                                        <div class="slide__body">
                                            <h3 class="slide__title">{{ $project['title'] }}</h3>
                                            <p class="slide__subtitle">{{ $project['subtitle'] }}</p>
                                            <p class="slide__desc">{{ $project['description'] }}</p>
                                            <div class="slide__tags">
                                                @foreach($project['tags'] as $tag)
                                                    <span class="tag">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn--dark-outline btn--sm" data-open-drawer>
                                                <span>View Project Details</span>
                                                <svg class="btn__arrow" width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <path d="M3 8H13M13 8L8.5 3.5M13 8L8.5 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="slide__footer">
                                            <div class="slide__company">
                                                <strong>{{ $project['company'] }}</strong>
                                                <span>{{ $project['period'] }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="slide__stage">
                                        <span class="stage-bg-num" aria-hidden="true">{{ $project['index'] }}</span>
                                        <div class="mockup-wrap">
                                            @include('partials.project-mockup', ['mockup' => $project['mockup']])
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <button type="button" class="side-arrow side-arrow--next" id="slideNext" aria-label="Next project">
                        <svg width="20" height="20" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                        </svg>
                    </button>
                </div>

                <!-- Academic Projects Hairline List -->
                <div class="academic" data-reveal>
                    <div class="academic__head">
                        <h3 class="academic__title">Academic Projects</h3>
                        <span class="mono" style="font-size: 0.72rem; color: var(--dark-mute);">Politeknik Negeri Indramayu</span>
                    </div>
                    <div class="academic__list">
                        @foreach($academicProjects as $acad)
                            <div class="academic__row">
                                <span class="academic__idx">{{ $acad['index'] }}</span>
                                <span class="academic__name">{{ $acad['title'] }}</span>
                                <span class="academic__stack">{{ $acad['stack'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             03 / EXPERIENCE, EDUCATION & CERTIFICATIONS
             ================================================================ -->
        <section id="experience" class="journey" data-section="experience" data-theme="light">
            <div class="container">
                <div class="journey__grid">
                    <div class="sticky-col" data-reveal="left">
                        <span class="eyebrow">03 / Journey</span>
                        <h2 class="section-title">
                            Work experience <span class="serif-italic">&amp;</span> education
                        </h2>
                        <p class="section-lead">
                            Track record building multi-role mobile applications and web systems across production teams and academic work.
                        </p>
                    </div>

                    <div class="timeline" id="experienceTimeline">
                        <div class="timeline__spine" id="timelineSpine" aria-hidden="true"></div>

                        @foreach($experiences as $idx => $exp)
                            <article class="exp-card" data-reveal style="--delay: {{ $idx * 90 }}ms;">
                                <div class="exp-card__head">
                                    <h3 class="exp-card__role">{{ $exp['role'] }}</h3>
                                    <span class="exp-card__period">{{ $exp['period'] }}</span>
                                </div>
                                <div class="exp-card__company-row">
                                    <span class="exp-card__company">{{ $exp['company'] }}</span>
                                    <span class="badge-subtle">{{ $exp['type'] }}</span>
                                </div>
                                <ul class="exp-card__list">
                                    @foreach($exp['items'] as $bullet)
                                        <li>{{ $bullet }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="credentials">
                    <div data-reveal>
                        <h3 class="cred-block__title">Education</h3>
                        <div class="edu-card">
                            <div class="edu-card__period">{{ $education['period'] }}</div>
                            <h4 class="edu-card__degree">{{ $education['degree'] }}</h4>
                            <p class="edu-card__school">{{ $education['institution'] }}</p>
                            <div class="edu-card__meta">
                                <span>{{ $education['gpa'] }}</span>
                                <span>·</span>
                                <span>{{ $education['note'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div data-reveal style="--delay: 120ms;">
                        <h3 class="cred-block__title">Certifications</h3>
                        <div class="cert-list">
                            @foreach($certifications as $cert)
                                <div class="cert-row">
                                    <div>
                                        <h4 class="cert-row__title">{{ $cert['title'] }}</h4>
                                        <span class="cert-row__issuer">{{ $cert['issuer'] }}</span>
                                    </div>
                                    <span class="cert-row__date">{{ $cert['date'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             04 / SKILLS & TOOLS
             ================================================================ -->
        <section id="skills" class="skills" data-section="skills" data-theme="light">
            <div class="container">
                <div class="skills__top" data-reveal>
                    <div>
                        <span class="eyebrow">04 / Capabilities</span>
                        <h2 class="section-title" style="margin-bottom:0;">
                            Skills <span class="serif-italic">&amp;</span> daily tools
                        </h2>
                    </div>

                    <div class="skill-tabs" role="tablist" aria-label="Skill categories">
                        <span class="skill-tabs__indicator" id="skillIndicator" aria-hidden="true"></span>
                        <button type="button" class="skill-tab is-active" role="tab" aria-selected="true" data-skill-tab="teknis">Technical</button>
                        <button type="button" class="skill-tab" role="tab" aria-selected="false" data-skill-tab="tools">Tools</button>
                        <button type="button" class="skill-tab" role="tab" aria-selected="false" data-skill-tab="soft">Soft Skills</button>
                    </div>
                </div>

                @foreach($skills as $panelKey => $items)
                    <div
                        class="skills__panel {{ $panelKey === 'teknis' ? 'is-active' : '' }}"
                        data-skill-panel="{{ $panelKey }}"
                        role="tabpanel"
                    >
                        @foreach($items as $skill)
                            <div class="skill-card">
                                <span class="skill-card__group">{{ $skill['group'] }}</span>
                                <h3 class="skill-card__name">{{ $skill['name'] }}</h3>
                                <p class="skill-card__context">{{ $skill['context'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ================================================================
             05 / CONTACT & FOOTER
             ================================================================ -->
        <section id="contact" class="contact" data-section="contact" data-theme="dark">
            <div class="container">
                <div data-reveal>
                    <span class="eyebrow eyebrow--accent">05 / Contact</span>
                    <h2 class="contact__title">
                        Let’s talk about your next mobile <span class="serif-italic">or</span> web project.
                    </h2>

                    <a href="mailto:{{ $profile['email'] }}" class="email-cta">
                        {{ $profile['email'] }}
                    </a>
                </div>

                <div class="contact__grid" data-reveal style="--delay: 120ms;">
                    <div>
                        <div class="contact-item__label">Phone / WhatsApp</div>
                        <a href="{{ $profile['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="contact-item__value">
                            {{ $profile['phone_display'] }} ↗
                        </a>
                        <button type="button" class="contact-item__sub mono" data-copy="{{ $profile['phone_display'] }}" data-copy-label="Phone number" style="text-align:left; text-decoration: underline; text-underline-offset: 3px;">
                            Copy number
                        </button>
                    </div>

                    <div>
                        <div class="contact-item__label">LinkedIn</div>
                        <a href="{{ $profile['linkedin_href'] }}" target="_blank" rel="noopener noreferrer" class="contact-item__value">
                            {{ $profile['linkedin_display'] }} ↗
                        </a>
                    </div>

                    <div>
                        <div class="contact-item__label">Location</div>
                        <span class="contact-item__value">{{ $profile['location'] }}</span>
                        <span class="contact-item__sub">{{ $profile['address'] }}</span>
                    </div>

                    <div>
                        <div class="contact-item__label">Instagram</div>
                        <span class="contact-item__value mono">{{ $profile['handle'] }}</span>
                    </div>
                </div>

                <footer class="site-footer">
                    <span>© {{ date('Y') }} {{ $profile['name'] }} — {{ $profile['role'] }}</span>
                </footer>
            </div>
        </section>
    </main>

    <!-- Case Study Slide-Over Drawer -->
    <div class="drawer-backdrop" id="drawerBackdrop" aria-hidden="true"></div>
    <aside class="drawer" id="projectDrawer" role="dialog" aria-modal="true" aria-labelledby="drawerTitle" aria-hidden="true">
        <div class="drawer__head">
            <span class="eyebrow eyebrow--accent" id="drawerIndex">01 / Project</span>
            <button type="button" class="drawer__close" id="drawerClose" aria-label="Close project details">×</button>
        </div>

        <h3 class="drawer__title" id="drawerTitle">Project Title</h3>
        <p class="drawer__subtitle" id="drawerSubtitle">Project subtitle</p>

        <div class="drawer__meta-grid">
            <div>
                <div class="drawer__meta-label">Company</div>
                <div class="drawer__meta-val" id="drawerCompany">—</div>
            </div>
            <div>
                <div class="drawer__meta-label">Period</div>
                <div class="drawer__meta-val" id="drawerPeriod">—</div>
            </div>
            <div>
                <div class="drawer__meta-label">Category</div>
                <div class="drawer__meta-val" id="drawerCategory">—</div>
            </div>
            <div>
                <div class="drawer__meta-label">Domain</div>
                <div class="drawer__meta-val" id="drawerDomain">—</div>
            </div>
        </div>

        <div>
            <h4 class="drawer__section-label">Overview</h4>
            <p class="drawer__desc" id="drawerDesc"></p>
        </div>

        <div>
            <h4 class="drawer__section-label">Key Scope</h4>
            <ul class="drawer__list" id="drawerFeatures"></ul>
        </div>

        <div>
            <h4 class="drawer__section-label">Roles &amp; Departments</h4>
            <div class="drawer__chips" id="drawerRoles"></div>
        </div>
    </aside>

    <!-- Floating Back to Top Button -->
    <a href="#about" class="back-to-top" id="backToTop" aria-label="Back to top" title="Back to top">
        <svg width="18" height="18" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <path d="M8 13V3M8 3L3.5 7.5M8 3L12.5 7.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
        </svg>
    </a>

    <!-- Copy Toast -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/portfolio.js') }}?v={{ filemtime(public_path('js/portfolio.js')) }}" defer></script>
</body>
</html>
