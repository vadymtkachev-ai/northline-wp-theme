<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth bg-white">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>"/>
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
<body <?php body_class( 'font-sans text-ink antialiased leading-relaxed' ); ?>>
<?php wp_body_open(); ?>
<a href="#main"
   class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-navy focus:px-4 focus:py-2 focus:text-white">Skip
    to main content</a>

<!-- Header -->
<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:h-20 lg:px-8">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
           class="flex items-center gap-2 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
           aria-label="<?php echo esc_attr(get_bloginfo( 'name' )); ?> home">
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