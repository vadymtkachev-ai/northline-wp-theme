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
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/truck.png' ); ?>"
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