<?php get_header(); ?>

<?php while ( have_posts() ) :
    the_post();
    the_content();
endwhile; ?>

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
                <p id="form-note" class="text-sm text-muted">Fields marked <span class="text-accent"
                                                                                 aria-hidden="true">*</span><span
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

<?php get_footer();
