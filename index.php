<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-white">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description"
          content="NorthLine Freight is a US asset-based trucking carrier offering full truckload, LTL, refrigerated and expedited freight across 48 states."/>
    <meta name="theme-color" content="#0B1F3A"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap"
          rel="stylesheet"/>
    <?php wp_head(); ?>
</head>
<body class="font-sans text-ink antialiased leading-relaxed">

<a href="#main"
   class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-navy focus:px-4 focus:py-2 focus:text-white">Skip
    to main content</a>

<!-- Header -->
<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:h-20 lg:px-8">
        <a href="#top"
           class="flex items-center gap-2 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
           aria-label="NorthLine Freight home">
        <span class="flex h-9 w-9 items-center justify-center rounded-md bg-navy text-white" aria-hidden="true">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
               stroke-linecap="round" stroke-linejoin="round"><path d="M4 20 12 4l8 16"/><path d="M8 14h8"
                                                                                               stroke="#F97316"/></svg>
        </span>
            <span class="font-display text-lg font-extrabold tracking-tight text-navy">NorthLine<span
                        class="text-accent"> Freight</span></span>
        </a>

        <nav aria-label="Primary" class="hidden lg:block">
            <ul class="flex items-center gap-8 text-sm font-medium text-muted">
                <li><a class="hover:text-navy focus:outline-none focus-visible:text-navy focus-visible:underline"
                       href="#services">Services</a></li>
                <li><a class="hover:text-navy focus:outline-none focus-visible:text-navy focus-visible:underline"
                       href="#why">Why Us</a></li>
                <li><a class="hover:text-navy focus:outline-none focus-visible:text-navy focus-visible:underline"
                       href="#testimonials">Testimonials</a></li>
                <li><a class="hover:text-navy focus:outline-none focus-visible:text-navy focus-visible:underline"
                       href="#contact">Contact</a></li>
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <a href="#quote"
               class="hidden rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-accent-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 sm:inline-flex">Get
                a Quote</a>

            <!-- Mobile menu (no JS) -->
            <details class="relative lg:hidden">
                <summary
                        class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-md border border-slate-200 text-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        aria-label="Toggle menu">
                    <svg class="icon-open h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg class="icon-close h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </summary>
                <nav aria-label="Mobile"
                     class="absolute right-0 mt-3 w-60 rounded-lg border border-slate-200 bg-white p-2 shadow-lg">
                    <ul class="flex flex-col text-sm font-medium text-ink">
                        <li><a class="block rounded-md px-3 py-2.5 hover:bg-navy-50" href="#services">Services</a></li>
                        <li><a class="block rounded-md px-3 py-2.5 hover:bg-navy-50" href="#why">Why Us</a></li>
                        <li><a class="block rounded-md px-3 py-2.5 hover:bg-navy-50"
                               href="#testimonials">Testimonials</a></li>
                        <li><a class="block rounded-md px-3 py-2.5 hover:bg-navy-50" href="#contact">Contact</a></li>
                        <li class="pt-2"><a
                                    class="block rounded-md bg-accent px-3 py-2.5 text-center font-semibold text-white hover:bg-accent-hover"
                                    href="#quote">Get a Quote</a></li>
                    </ul>
                </nav>
            </details>
        </div>
    </div>
</header>

<main id="main">

    <!-- Hero -->
    <section id="top" aria-labelledby="hero-title" class="relative">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 md:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div class="flex flex-col gap-6">
                <p class="inline-flex w-fit items-center gap-2 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold uppercase tracking-wider text-accent">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    Asset-based carrier &middot; USDOT 3847291
                </p>
                <h1 id="hero-title"
                    class="font-display text-4xl font-extrabold leading-tight tracking-tight text-navy text-balance sm:text-5xl lg:text-6xl">
                    Freight that arrives <span class="text-accent">when you said it would.</span>
                </h1>
                <p class="max-w-xl text-lg text-muted text-pretty">
                    NorthLine Freight moves full truckload, LTL, temperature-controlled and time-critical shipments
                    across the lower 48 &mdash; with our own trucks, our own drivers and real people answering the phone
                    24/7.
                </p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="#quote"
                       class="inline-flex items-center justify-center gap-2 rounded-md bg-accent px-6 py-3.5 text-base font-semibold text-white transition-colors hover:bg-accent-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                        Request a Free Quote
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                             aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>
                    <a href="#services"
                       class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-base font-semibold text-navy transition-colors hover:bg-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-navy focus-visible:ring-offset-2">
                        Explore Services
                    </a>
                </div>
                <ul class="flex flex-wrap gap-x-6 gap-y-2 pt-2 text-sm text-muted" aria-label="Highlights">
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.5" aria-hidden="true">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        Real-time GPS tracking
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.5" aria-hidden="true">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        $1M cargo coverage
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.5" aria-hidden="true">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        Quotes in under 1 hour
                    </li>
                </ul>
            </div>

            <figure class="relative">
                <div class="absolute -bottom-4 -right-4 hidden h-full w-full rounded-2xl bg-navy-50 sm:block"
                     aria-hidden="true"></div>
                <img src="./img/truck.png"
                     alt="A white NorthLine Freight semi truck pulling a navy trailer along an open interstate highway at sunset"
                     class="relative aspect-[4/3] w-full rounded-2xl object-cover shadow-xl" width="1200" height="900"/>
                <figcaption
                        class="absolute bottom-4 left-4 flex items-center gap-3 rounded-lg bg-white/95 px-4 py-3 shadow-md">
            <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
              <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-500 opacity-60 motion-reduce:animate-none"></span>
              <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-600"></span>
            </span>
                    <span class="text-sm"><strong class="font-semibold text-navy">412 loads</strong> <span
                                class="text-muted">on the road right now</span></span>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- Services -->
    <section id="services" aria-labelledby="services-title" class="bg-navy-50 py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-2xl flex-col gap-4 text-center">
                <p class="text-sm font-semibold uppercase tracking-wider text-accent">Our Services</p>
                <h2 id="services-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl">One
                    carrier for every kind of load</h2>
                <p class="text-muted text-pretty">From a single pallet to a full 53&prime; trailer, we match the right
                    equipment and the right lane to your freight.</p>
            </div>

            <ul class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <li class="group flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-7 transition-shadow hover:shadow-lg">
            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-navy text-white transition-colors group-hover:bg-accent"
                  aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                   stroke-linecap="round" stroke-linejoin="round"><path d="M2 6h12v10H2zM14 9h4l4 4v3h-8z"/><circle
                          cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>
            </span>
                    <h3 class="font-display text-lg font-bold text-navy">Full Truckload (FTL)</h3>
                    <p class="text-sm text-muted">Dedicated 53&prime; dry vans for high-volume shipments. No stops, no
                        handling, direct to destination.</p>
                </li>
                <li class="group flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-7 transition-shadow hover:shadow-lg">
            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-navy text-white transition-colors group-hover:bg-accent"
                  aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                   stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path
                          d="M3 12l9 4 9-4"/><path d="M3 17l9 4 9-4"/></svg>
            </span>
                    <h3 class="font-display text-lg font-bold text-navy">Less-Than-Truckload (LTL)</h3>
                    <p class="text-sm text-muted">Share trailer space and pay only for what you ship. Ideal for 1&ndash;12
                        pallets on regular schedules.</p>
                </li>
                <li class="group flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-7 transition-shadow hover:shadow-lg">
            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-navy text-white transition-colors group-hover:bg-accent"
                  aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                   stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M4.9 6.5l14.2 11M19.1 6.5 4.9 17.5"/><path
                          d="m9 3 3 2 3-2M9 21l3-2 3 2"/></svg>
            </span>
                    <h3 class="font-display text-lg font-bold text-navy">Refrigerated</h3>
                    <p class="text-sm text-muted">Reefer units holding -20&deg;F to 70&deg;F with continuous temperature
                        logging for food and pharma.</p>
                </li>
                <li class="group flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-7 transition-shadow hover:shadow-lg">
            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-navy text-white transition-colors group-hover:bg-accent"
                  aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                   stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"/></svg>
            </span>
                    <h3 class="font-display text-lg font-bold text-navy">Expedited</h3>
                    <p class="text-sm text-muted">Team drivers and priority dispatch for time-critical freight &mdash;
                        wheels rolling within 2 hours.</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- Why choose us -->
    <section id="why" aria-labelledby="why-title" class="py-20 md:py-28">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-3 lg:gap-16 lg:px-8">
            <div class="flex flex-col gap-4">
                <p class="text-sm font-semibold uppercase tracking-wider text-accent">Why NorthLine</p>
                <h2 id="why-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl">Built
                    for shippers who can&apos;t afford surprises</h2>
                <p class="text-muted text-pretty">We own our fleet and employ our drivers, so the people who promise
                    your delivery are the same people who make it.</p>
            </div>

            <ul class="grid gap-10 sm:grid-cols-3 lg:col-span-2 lg:gap-8">
                <li class="flex flex-col gap-3 border-t-2 border-accent pt-6">
                    <svg class="h-7 w-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <h3 class="font-display text-lg font-bold text-navy">Safety-first fleet</h3>
                    <p class="text-sm text-muted">Late-model trucks averaging under 3 years old, CSA scores well below
                        national averages, and ELD-compliant from day one.</p>
                </li>
                <li class="flex flex-col gap-3 border-t-2 border-accent pt-6">
                    <svg class="h-7 w-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="10" r="3"/>
                        <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/>
                    </svg>
                    <h3 class="font-display text-lg font-bold text-navy">Live visibility</h3>
                    <p class="text-sm text-muted">Track every load in real time through our shipper portal, with
                        automatic ETA alerts and digital proof of delivery.</p>
                </li>
                <li class="flex flex-col gap-3 border-t-2 border-accent pt-6">
                    <svg class="h-7 w-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>
                    </svg>
                    <h3 class="font-display text-lg font-bold text-navy">A dedicated rep</h3>
                    <p class="text-sm text-muted">One named account manager who knows your lanes and docks &mdash; plus
                        24/7/365 dispatch when plans change.</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- Stats -->
    <section aria-label="Company at a glance" class="bg-navy text-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 md:py-16 lg:px-8">
            <dl class="grid grid-cols-2 gap-y-10 text-center lg:grid-cols-4 lg:divide-x lg:divide-white/15">
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-sm text-slate-300">Years in business</dt>
                    <dd class="font-display text-4xl font-extrabold md:text-5xl">27<span
                                class="text-orange-400">+</span></dd>
                </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-sm text-slate-300">Company-owned trucks</dt>
                    <dd class="font-display text-4xl font-extrabold md:text-5xl">850</dd>
                </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-sm text-slate-300">States covered</dt>
                    <dd class="font-display text-4xl font-extrabold md:text-5xl">48</dd>
                </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-sm text-slate-300">On-time delivery</dt>
                    <dd class="font-display text-4xl font-extrabold md:text-5xl">98.7<span
                                class="text-orange-400">%</span></dd>
                </div>
            </dl>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" aria-labelledby="testimonials-title" class="py-20 md:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-2xl flex-col gap-4 text-center">
                <p class="text-sm font-semibold uppercase tracking-wider text-accent">Testimonials</p>
                <h2 id="testimonials-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl">
                    Trusted by shippers coast to coast</h2>
            </div>

            <ul class="mt-14 grid gap-6 md:grid-cols-3">
                <li>
                    <figure class="flex h-full flex-col gap-6 rounded-xl border border-slate-200 bg-white p-8">
                        <div class="flex gap-1 text-accent" role="img" aria-label="5 out of 5 stars">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                        </div>
                        <blockquote class="flex-1 text-ink text-pretty">
                            <p>&ldquo;We switched our Midwest lanes to NorthLine two years ago and haven&apos;t had a
                                single missed appointment at our DCs since. Their dispatch team is the best we&apos;ve
                                worked with.&rdquo;</p>
                        </blockquote>
                        <figcaption class="flex items-center gap-3 border-t border-slate-100 pt-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-navy-50 font-display font-bold text-navy"
                                  aria-hidden="true">MR</span>
                            <span class="flex flex-col text-sm">
                  <span class="font-semibold text-navy">Maria Reyes</span>
                  <span class="text-muted">Logistics Director, Harvest Valley Foods</span>
                </span>
                        </figcaption>
                    </figure>
                </li>
                <li>
                    <figure class="flex h-full flex-col gap-6 rounded-xl border border-slate-200 bg-white p-8">
                        <div class="flex gap-1 text-accent" role="img" aria-label="5 out of 5 stars">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                        </div>
                        <blockquote class="flex-1 text-ink text-pretty">
                            <p>&ldquo;A production line was down and we needed parts from Ohio to Texas overnight.
                                NorthLine had a team truck at our dock in 90 minutes. That&apos;s a partner.&rdquo;</p>
                        </blockquote>
                        <figcaption class="flex items-center gap-3 border-t border-slate-100 pt-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-navy-50 font-display font-bold text-navy"
                                  aria-hidden="true">DK</span>
                            <span class="flex flex-col text-sm">
                  <span class="font-semibold text-navy">David Kim</span>
                  <span class="text-muted">Supply Chain Manager, Apex Components</span>
                </span>
                        </figcaption>
                    </figure>
                </li>
                <li>
                    <figure class="flex h-full flex-col gap-6 rounded-xl border border-slate-200 bg-white p-8">
                        <div class="flex gap-1 text-accent" role="img" aria-label="5 out of 5 stars">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                        </div>
                        <blockquote class="flex-1 text-ink text-pretty">
                            <p>&ldquo;Their reefer temperature reports make our FDA audits painless. Clear pricing, no
                                hidden accessorials, and drivers who actually care about the product.&rdquo;</p>
                        </blockquote>
                        <figcaption class="flex items-center gap-3 border-t border-slate-100 pt-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-navy-50 font-display font-bold text-navy"
                                  aria-hidden="true">SO</span>
                            <span class="flex flex-col text-sm">
                  <span class="font-semibold text-navy">Sarah O&apos;Connell</span>
                  <span class="text-muted">VP Operations, ClearPath Pharma</span>
                </span>
                        </figcaption>
                    </figure>
                </li>
            </ul>
        </div>
    </section>

    <!-- Quote form -->
    <section id="quote" aria-labelledby="quote-title" class="bg-navy-50 py-20 md:py-28">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-5 lg:gap-16 lg:px-8">
            <div class="flex flex-col gap-5 lg:col-span-2">
                <p class="text-sm font-semibold uppercase tracking-wider text-accent">Get a Quote</p>
                <h2 id="quote-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl">Tell
                    us about your shipment</h2>
                <p class="text-muted text-pretty">Share a few details and a NorthLine rep will send a firm, all-in rate
                    &mdash; usually within one business hour.</p>
                <ul class="flex flex-col gap-3 pt-2 text-sm text-ink">
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-accent" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        No obligation, no spam &mdash; ever
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-accent" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        Spot and contract rates available
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-accent" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        Prefer to talk? Call <a href="tel:+18005550199"
                                                class="font-semibold text-navy underline underline-offset-2 hover:text-accent">(800)
                            555-0199</a></li>
                </ul>
            </div>

            <form action="#" method="post"
                  class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10 lg:col-span-3"
                  aria-describedby="form-note">
                <p id="form-note" class="text-sm text-muted">Fields marked <span class="text-accent" aria-hidden="true">*</span><span
                            class="sr-only">with an asterisk</span> are required.</p>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="flex flex-col gap-2 sm:col-span-2">
                        <label for="name" class="text-sm font-medium text-navy">Full name <span class="text-accent"
                                                                                                aria-hidden="true">*</span></label>
                        <input id="name" name="name" type="text" autocomplete="name" required
                               class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                               placeholder="Jane Smith"/>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-sm font-medium text-navy">Email <span class="text-accent"
                                                                                             aria-hidden="true">*</span></label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                               placeholder="jane@company.com"/>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="phone" class="text-sm font-medium text-navy">Phone <span class="text-accent"
                                                                                             aria-hidden="true">*</span></label>
                        <input id="phone" name="phone" type="tel" autocomplete="tel" required
                               class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                               placeholder="(555) 123-4567"/>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="pickup-zip" class="text-sm font-medium text-navy">Pickup ZIP <span
                                    class="text-accent" aria-hidden="true">*</span></label>
                        <input id="pickup-zip" name="pickup_zip" type="text" inputmode="numeric" pattern="[0-9]{5}"
                               maxlength="5" autocomplete="off" required aria-describedby="zip-hint"
                               class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                               placeholder="60601"/>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="delivery-zip" class="text-sm font-medium text-navy">Delivery ZIP <span
                                    class="text-accent" aria-hidden="true">*</span></label>
                        <input id="delivery-zip" name="delivery_zip" type="text" inputmode="numeric" pattern="[0-9]{5}"
                               maxlength="5" autocomplete="off" required aria-describedby="zip-hint"
                               class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                               placeholder="75201"/>
                    </div>
                    <p id="zip-hint" class="-mt-2 text-xs text-muted sm:col-span-2">Use a 5-digit US ZIP code.</p>
                    <div class="flex flex-col gap-2 sm:col-span-2">
                        <label for="freight-type" class="text-sm font-medium text-navy">Freight type <span
                                    class="text-accent" aria-hidden="true">*</span></label>
                        <select id="freight-type" name="freight_type" required
                                class="rounded-md border border-slate-300 bg-white px-4 py-3 text-base text-ink focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20">
                            <option value="" disabled selected>Select a service</option>
                            <option value="ftl">Full Truckload (FTL)</option>
                            <option value="ltl">Less-Than-Truckload (LTL)</option>
                            <option value="refrigerated">Refrigerated</option>
                            <option value="expedited">Expedited</option>
                            <option value="other">Not sure / Other</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 sm:col-span-2">
                        <label for="message" class="text-sm font-medium text-navy">Shipment details</label>
                        <textarea id="message" name="message" rows="4"
                                  class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                                  placeholder="Weight, pallet count, pickup date, special handling&hellip;"></textarea>
                    </div>
                </div>

                <button type="submit"
                        class="mt-2 inline-flex items-center justify-center gap-2 rounded-md bg-accent px-6 py-3.5 text-base font-semibold text-white transition-colors hover:bg-accent-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                    Request My Quote
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                         aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </button>
            </form>
        </div>
    </section>
</main>

<!-- Footer -->
<footer id="contact" class="bg-navy text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div class="flex flex-col gap-4">
            <a href="#top" class="flex items-center gap-2" aria-label="NorthLine Freight home">
          <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white text-navy" aria-hidden="true">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round"><path d="M4 20 12 4l8 16"/><path d="M8 14h8"
                                                                                                 stroke="#C2410C"/></svg>
          </span>
                <span class="font-display text-lg font-extrabold text-white">NorthLine<span class="text-orange-400"> Freight</span></span>
            </a>
            <p class="text-sm">Reliable asset-based trucking across the lower 48 since 1999.</p>
            <ul class="flex gap-3" aria-label="Social media">
                <li><a href="#" aria-label="NorthLine Freight on LinkedIn"
                       class="flex h-10 w-10 items-center justify-center rounded-md bg-white/10 text-white transition-colors hover:bg-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4v11H3zM9.5 9.75h3.8v1.5h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1v5.45h-4v-4.83c0-1.15-.02-2.63-1.6-2.63-1.6 0-1.85 1.25-1.85 2.55v4.91h-4z"/>
                        </svg>
                    </a></li>
                <li><a href="#" aria-label="NorthLine Freight on Facebook"
                       class="flex h-10 w-10 items-center justify-center rounded-md bg-white/10 text-white transition-colors hover:bg-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.87.25-1.46 1.5-1.46H16.6V4.46A21 21 0 0 0 14.3 4.3c-2.25 0-3.8 1.37-3.8 3.9v2.3H8v3h2.5V21z"/>
                        </svg>
                    </a></li>
                <li><a href="#" aria-label="NorthLine Freight on X"
                       class="flex h-10 w-10 items-center justify-center rounded-md bg-white/10 text-white transition-colors hover:bg-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.48 21H2.4l7.17-8.2L2 3h6.33l4.37 5.77zm-1.08 16.18h1.7L7.4 4.73H5.58z"/>
                        </svg>
                    </a></li>
                <li><a href="#" aria-label="NorthLine Freight on YouTube"
                       class="flex h-10 w-10 items-center justify-center rounded-md bg-white/10 text-white transition-colors hover:bg-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.75 15.1V8.9L15.5 12z"/>
                        </svg>
                    </a></li>
            </ul>
        </div>

        <nav aria-labelledby="footer-services">
            <h2 id="footer-services" class="font-display text-sm font-bold uppercase tracking-wider text-white">
                Services</h2>
            <ul class="mt-4 flex flex-col gap-3 text-sm">
                <li><a href="#services" class="hover:text-white focus:outline-none focus-visible:underline">Full
                        Truckload</a></li>
                <li><a href="#services" class="hover:text-white focus:outline-none focus-visible:underline">LTL
                        Shipping</a></li>
                <li><a href="#services"
                       class="hover:text-white focus:outline-none focus-visible:underline">Refrigerated</a></li>
                <li><a href="#services"
                       class="hover:text-white focus:outline-none focus-visible:underline">Expedited</a></li>
            </ul>
        </nav>

        <nav aria-labelledby="footer-company">
            <h2 id="footer-company" class="font-display text-sm font-bold uppercase tracking-wider text-white">
                Company</h2>
            <ul class="mt-4 flex flex-col gap-3 text-sm">
                <li><a href="#why" class="hover:text-white focus:outline-none focus-visible:underline">About Us</a></li>
                <li><a href="#" class="hover:text-white focus:outline-none focus-visible:underline">Careers &amp;
                        Driving Jobs</a></li>
                <li><a href="#" class="hover:text-white focus:outline-none focus-visible:underline">Shipper Portal</a>
                </li>
                <li><a href="#" class="hover:text-white focus:outline-none focus-visible:underline">Privacy Policy</a>
                </li>
            </ul>
        </nav>

        <div>
            <h2 class="font-display text-sm font-bold uppercase tracking-wider text-white">Contact</h2>
            <address class="mt-4 flex flex-col gap-3 text-sm not-italic">
                <span>1200 Lakeshore Logistics Pkwy<br/>Columbus, OH 43215</span>
                <a href="tel:+18005550199" class="hover:text-white">(800) 555-0199</a>
                <a href="mailto:quotes@northlinefreight.com" class="hover:text-white">quotes@northlinefreight.com</a>
                <span>Dispatch open 24/7/365</span>
            </address>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-xs text-slate-400 sm:flex-row sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; 2026 NorthLine Freight, Inc. All rights reserved.</p>
            <p>USDOT 3847291 &middot; MC 994512</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
