<?php get_header(); ?>

    <section class="mx-auto flex max-w-3xl flex-col items-center gap-6 px-4 py-24 text-center sm:px-6 md:py-32">
        <p class="font-display text-7xl font-extrabold text-accent sm:text-8xl">404</p>
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl">
			<?php esc_html_e( 'This shipment took a wrong turn', 'northline' ); ?>
        </h1>
        <p class="max-w-xl text-lg text-muted text-pretty">
			<?php esc_html_e( 'The page you are looking for has moved or never existed. Let’s get you back on route.', 'northline' ); ?>
        </p>
        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
               class="inline-flex items-center justify-center rounded-md bg-accent px-6 py-3.5 text-base font-semibold text-white transition-colors hover:bg-accent-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
				<?php esc_html_e( 'Back to home', 'northline' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"
               class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-base font-semibold text-navy transition-colors hover:bg-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-navy focus-visible:ring-offset-2">
				<?php esc_html_e( 'Get a quote', 'northline' ); ?>
            </a>
        </div>
    </section>

<?php get_footer();
