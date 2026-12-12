<?php
$eyebrow = get_field( 'eyebrow' );
$title   = get_field( 'title' );
$items   = get_field( 'items' ); ?>
<!-- Testimonials -->
<section id="testimonials" aria-labelledby="testimonials-title" class="py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal class="mx-auto flex max-w-2xl flex-col gap-4 text-center">
            <?php if ( ! empty( $eyebrow ) ) : ?>
                <p class="text-sm font-semibold uppercase tracking-wider text-accent"><?php echo esc_html( $eyebrow ); ?></p>
            <?php endif; ?>
            <?php if ( ! empty( $title ) ) : ?>
                <h2 id="testimonials-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
        </div>
        <?php if ( ! empty( $items ) ) : ?>
            <ul data-reveal-group class="mt-14 grid gap-6 md:grid-cols-3">
                <?php foreach ( $items as $item ) : ?>
                    <?php $initials = northline_initials( (string) ( $item['name'] ?? '' ) ); ?>
                    <li data-reveal-item>
                        <figure class="flex h-full flex-col gap-6 rounded-xl border border-slate-200 bg-white p-8">
                            <?php if ( ! empty( $item['rating'] ) ) : ?>
                                <?php $rating = max( 1, min( 5, (int) $item['rating'] ) ); ?>
                                <div class="flex gap-1 text-accent" role="img"
                                     aria-label="<?php echo esc_attr( sprintf( '%d out of 5 stars', $rating ) ); ?>">
                                    <?php for ( $i = 0; $i < $rating; $i ++ ) : ?>
                                        <?php get_template_part( 'template-parts/icons/rate-star' ); ?>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ( ! empty( $item['quote'] ) ) : ?>
                                <blockquote class="flex-1 text-ink text-pretty">
                                    <p>&ldquo;<?php echo esc_html( $item['quote'] ); ?>&rdquo;</p>
                                </blockquote>
                            <?php endif; ?>
                            <figcaption class="flex items-center gap-3 border-t border-slate-100 pt-5">
                                <?php if ( ! empty( $initials ) ) : ?>
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-navy-50 font-display font-bold text-navy"
                                          aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
                                <?php endif; ?>
                                <span class="flex flex-col text-sm">
                                    <?php if ( ! empty( $item['name'] ) ) : ?>
                                        <span class="font-semibold text-navy"><?php echo esc_html( $item['name'] ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $item['position'] ) ) : ?>
                                        <span class="text-muted"><?php echo esc_html( $item['position'] ); ?></span>
                                    <?php endif; ?>
								</span>
                            </figcaption>
                        </figure>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>
