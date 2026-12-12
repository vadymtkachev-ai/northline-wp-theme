<?php
$eyebrow     = get_field( 'eyebrow' );
$title       = get_field( 'title' );
$description = get_field( 'description' );
$items       = get_field( 'items' ); ?>
<section id="why" aria-labelledby="why-title" class="py-20 md:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-3 lg:gap-16 lg:px-8">
        <div data-reveal class="flex flex-col gap-4">
            <?php if ( ! empty( $eyebrow ) ) : ?>
                <p class="text-sm font-semibold uppercase tracking-wider text-accent"><?php echo esc_html( $eyebrow ); ?></p>
            <?php endif; ?>
            <?php if ( ! empty( $title ) ) : ?>
                <h2 id="why-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            <?php if ( ! empty( $description ) ) : ?>
                <p class="text-muted text-pretty"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
        </div>
        <?php if ( ! empty( $items ) ) : ?>
            <ul data-reveal-group class="grid gap-10 sm:grid-cols-3 lg:col-span-2 lg:gap-8">
                <?php foreach ( $items as $item ) : ?>
                    <li data-reveal-item class="flex flex-col gap-3">
                        <span data-line class="block h-0.5 mb-3 w-full origin-left bg-accent" aria-hidden="true"></span>
                        <?php if ( ! empty( $item['icon'] ) ) : ?>
                            <?php get_template_part( 'template-parts/icons/' . $item['icon'] ); ?>
                        <?php endif; ?>
                        <?php if ( ! empty( $item['title'] ) ) : ?>
                            <h3 class="font-display text-lg font-bold text-navy"><?php echo esc_html( $item['title'] ); ?></h3>
                        <?php endif; ?>
                        <?php if ( ! empty( $item['text'] ) ) : ?>
                            <p class="text-sm text-muted"><?php echo esc_html( $item['text'] ); ?></p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>