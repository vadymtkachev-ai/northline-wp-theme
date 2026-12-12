<?php
$company   = northline_option( 'company' );
$contacts  = northline_option( 'contacts' );
$social    = northline_option( 'social' );
$street    = $contacts['street'] ?? '';
$city_line = trim( sprintf( '%s, %s %s', $contacts['city'] ?? '', $contacts['state'] ?? '', $contacts['zip'] ?? '' ), ' ,' ); ?>

</main>
<!-- Footer -->
<footer id="contact" class="bg-navy text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div class="flex flex-col gap-4">
            <a href="<?php echo esc_url( home_url( '/#top' ) ); ?>" class="flex items-center gap-2"
               aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
          <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white text-navy" aria-hidden="true">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round"><path d="M4 20 12 4l8 16"/><path d="M8 14h8"
                                                                                                 stroke="#C2410C"/></svg>
          </span>
                <span class="font-display text-lg font-extrabold text-white">NorthLine<span class="text-orange-400"> Freight</span></span>
            </a>
            <?php if ( ! empty( $company['description'] ) ) : ?>
                <p class="text-sm"><?php echo esc_html( $company['description'] ); ?></p>
            <?php endif; ?>
            <?php if ( ! empty( $social['links'] ) ) : ?>
                <ul class="flex gap-3" aria-label="Social media">
                    <?php foreach ( $social['links'] as $link ) : ?>
                        <?php if ( empty( $link['show'] ) || empty( $link['url'] ) || empty( $link['network']['value'] ) ) {
                            continue;
                        } ?>
                        <li>
                            <a href="<?php echo esc_url( $link['url'] ); ?>"
                               aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' on ' . $link['network']['label'] . ' (opens in a new tab)' ); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex h-10 w-10 items-center justify-center rounded-md bg-white/10 text-white transition-colors hover:bg-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                                <?php get_template_part( 'template-parts/icons/' . $link['network']['value'] ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <?php if ( has_nav_menu( 'footer_services' ) ) : ?>
            <nav aria-labelledby="footer-services">
                <h2 id="footer-services" class="font-display text-sm font-bold uppercase tracking-wider text-white">
                    <?php echo esc_html( wp_get_nav_menu_name( 'footer_services' ) ); ?></h2>
                <?php wp_nav_menu( [
                        'theme_location' => 'footer_services',
                        'container'      => false,
                        'menu_class'     => 'mt-4 flex flex-col gap-3 text-sm',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                        'link_class'     => 'hover:text-white focus:outline-none focus-visible:underline',
                ] ); ?>
            </nav>
        <?php endif; ?>

        <?php if ( has_nav_menu( 'footer_company' ) ) : ?>
            <nav aria-labelledby="footer-company">
                <h2 id="footer-company" class="font-display text-sm font-bold uppercase tracking-wider text-white">
                    <?php echo esc_html( wp_get_nav_menu_name( 'footer_company' ) ); ?></h2>
                <?php wp_nav_menu( [
                        'theme_location' => 'footer_company',
                        'container'      => false,
                        'menu_class'     => 'mt-4 flex flex-col gap-3 text-sm',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                        'link_class'     => 'hover:text-white focus:outline-none focus-visible:underline',
                ] ); ?>
            </nav>
        <?php endif; ?>

        <div>
            <h2 class="font-display text-sm font-bold uppercase tracking-wider text-white">Contact</h2>
            <address class="mt-4 flex flex-col gap-3 text-sm not-italic">
                <?php if ( $street || $city_line ) : ?>
                    <p><?php echo esc_html( $street ); ?><?php if ( $street && $city_line ) : ?><br><?php endif; ?><?php echo esc_html( $city_line ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $contacts['phone'] ) ) : ?>
                    <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]+/', '', $contacts['phone'] ) ); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="hover:text-white"><?php echo esc_html( $contacts['phone'] ); ?></a>
                <?php endif; ?>
                <?php if ( ! empty( $contacts['email'] ) ) : ?>
                    <a href="<?php echo esc_url( 'mailto:' . antispambot( $contacts['email'] ) ); ?>" target="_blank"
                       rel="noopener noreferrer"
                       class="hover:text-white"><?php echo antispambot( $contacts['email'] ); ?></a>
                <?php endif; ?>
                <?php if ( ! empty( $contacts['hours'] ) ) : ?>
                    <span><?php echo esc_html( $contacts['hours'] ); ?></span>
                <?php endif; ?>
            </address>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-xs text-slate-400 sm:flex-row sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>, Inc.
                All rights reserved.</p>
            <?php if ( ! empty( $company['legal_line'] ) ) : ?>
                <p><?php echo esc_html( $company['legal_line'] ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
