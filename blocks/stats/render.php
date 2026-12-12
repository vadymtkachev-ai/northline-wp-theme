<?php
$items = get_field( 'items' ); ?>
<!-- Stats -->
<section aria-label="Company at a glance" class="bg-navy text-white">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 md:py-16 lg:px-8">
		<?php if ( ! empty( $items ) ) : ?>
            <dl data-reveal-group class="grid grid-cols-2 gap-y-10 text-center lg:grid-cols-4 lg:divide-x lg:divide-white/15">
				<?php foreach ( $items as $item ) : ?>
                    <div data-reveal-item class="flex flex-col-reverse gap-1">
						<?php if ( ! empty( $item['label'] ) ) : ?>
                            <dt class="text-sm text-slate-300"><?php echo esc_html( $item['label'] ); ?></dt>
						<?php endif; ?>
						<?php if ( ! empty( $item['value'] ) ) : ?>
                            <dd class="font-display text-4xl font-extrabold md:text-5xl"><span data-counter="<?php echo esc_attr( $item['value'] ); ?>"><?php echo esc_html( $item['value'] ); ?></span><?php if ( ! empty( $item['suffix'] ) ) : ?><span class="text-orange-400"><?php echo esc_html( $item['suffix'] ); ?></span><?php endif; ?></dd>
						<?php endif; ?>
                    </div>
				<?php endforeach; ?>
            </dl>
		<?php endif; ?>
    </div>
</section>