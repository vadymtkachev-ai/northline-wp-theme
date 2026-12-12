<?php
$badge             = get_field( 'badge' );
$title             = get_field( 'title' );
$accent            = get_field( 'title_accent' );
$text              = get_field( 'text' );
$primary           = get_field( 'primary_button' ) ?: [];
$secondary         = get_field( 'secondary_button' ) ?: [];
$highlights        = get_field( 'highlights' ) ?: [];
$image             = get_field( 'image' );
$caption_highlight = get_field( 'image_caption_highlight' );
$caption_text      = get_field( 'image_caption_text' );
?>
<!-- Hero -->
<section id="top" aria-labelledby="hero-title" class="relative">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 md:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8">
        <div class="flex flex-col gap-6">
            <?php if ( ! empty( $badge ) ) : ?>
                <p data-hero-item
                   class="inline-flex w-fit items-center gap-2 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold uppercase tracking-wider text-accent">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    <?php echo esc_html( $badge ); ?>
                </p>
            <?php endif; ?>
            <?php if ( ! empty( $title ) ) : ?>
                <h1 data-hero-item id="hero-title"
                    class="font-display text-4xl font-extrabold leading-tight tracking-tight text-navy text-balance sm:text-5xl lg:text-6xl">
                    <?php echo esc_html( $title ); ?>
                    <?php if ( ! empty( $accent ) ) : ?>
                        <span class="text-accent"><?php echo esc_html( $accent ); ?></span>
                    <?php endif; ?>
                </h1>
            <?php endif; ?>
            <?php if ( ! empty( $text ) ) : ?>
                <p data-hero-item class="max-w-xl text-lg text-muted text-pretty">
                    <?php echo esc_html( $text ); ?>
                </p>
            <?php endif; ?>
            <div data-hero-item class="flex flex-col gap-3 sm:flex-row">
                <?php if ( ! empty( $primary['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $primary['url'] ); ?>"
                       class="inline-flex items-center justify-center gap-2 rounded-md bg-accent px-6 py-3.5 text-base font-semibold text-white transition-colors hover:bg-accent-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                            <?php if ( ! empty( $primary['target'] ) ) : ?>
                                target="<?php echo esc_attr( $primary['target'] ); ?>" rel="noopener noreferrer"
                            <?php endif; ?>>
                        <?php echo esc_html( $primary['title'] ); ?>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                             aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>
                <?php endif; ?>
                <?php if ( ! empty( $secondary['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $secondary['url'] ); ?>"
                       class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-base font-semibold text-navy transition-colors hover:bg-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-navy focus-visible:ring-offset-2"
                            <?php if ( ! empty( $secondary['target'] ) ) : ?>
                                target="<?php echo esc_attr( $secondary['target'] ); ?>" rel="noopener noreferrer"
                            <?php endif; ?>>
                        <?php echo esc_html( $secondary['title'] ); ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php if ( ! empty( $highlights ) ) : ?>
                <ul data-hero-item class="flex flex-wrap gap-x-6 gap-y-2 pt-2 text-sm text-muted"
                    aria-label="Highlights">
                    <?php foreach ( $highlights as $item ) : ?>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" aria-hidden="true">
                                <path d="m5 12 5 5L20 7"/>
                            </svg>
                            <?php echo esc_html( $item['text'] ); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <figure data-hero-image class="relative">
            <div class="absolute -bottom-4 -right-4 hidden h-full w-full rounded-2xl bg-navy-50 sm:block"
                 aria-hidden="true"></div>
            <?php if ( ! empty( $image['ID'] ) ) : ?>
                <?php echo wp_get_attachment_image( $image['ID'], 'large', false, [
                        'class'         => 'relative aspect-[4/3] w-full rounded-2xl object-cover shadow-xl',
                        'sizes'         => '(min-width: 1024px) 600px, 100vw',
                        'fetchpriority' => 'high',
                        'loading'       => 'eager',
                ] ); ?>
            <?php endif; ?>
            <?php if ( ! empty( $caption_highlight ) || ! empty( $caption_text ) ) : ?>
                <figcaption
                        class="absolute bottom-4 left-4 flex items-center gap-3 rounded-lg bg-white/95 px-4 py-3 shadow-md">
            <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
              <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-500 opacity-60 motion-reduce:animate-none"></span>
              <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-600"></span>
            </span>
                    <span class="text-sm">
                    <strong class="font-semibold text-navy"><?php echo esc_html( $caption_highlight ); ?></strong>
                    <span class="text-muted"><?php echo esc_html( $caption_text ); ?></span></span>
                </figcaption>
            <?php endif; ?>
        </figure>
    </div>
</section>