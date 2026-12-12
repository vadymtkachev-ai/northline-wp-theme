<?php
$eyebrow    = get_field( 'eyebrow' );
$title      = get_field( 'title' );
$label_text = get_field( 'label_text' );
$items      = get_field( 'items' ); ?>
<!-- Services -->
<section id="services" aria-labelledby="services-title" class="bg-navy-50 py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-2xl flex-col gap-4 text-center" data-reveal>
			<?php if ( ! empty( $eyebrow ) ) : ?>
                <p class="text-sm font-semibold uppercase tracking-wider text-accent"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $title ) ) : ?>
                <h2 id="services-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $label_text ) ) : ?>
                <p class="text-muted text-pretty"><?php echo esc_html( $label_text ); ?></p>
			<?php endif; ?>
        </div>

		<?php if ( ! empty( $items ) ): ?>
            <ul data-reveal-group class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $items as $item ): ?>
                    <li data-reveal-item class="group flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-7 transition-shadow hover:shadow-lg">
						<?php if ( ! empty( $item['icon'] ) ) : ?>
                            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-navy text-white transition-colors group-hover:bg-accent"
                                  aria-hidden="true">
							  <?php get_template_part( 'template-parts/icons/' . $item['icon'] ); ?>
							</span>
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
