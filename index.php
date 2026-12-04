<?php
/**
 * Index template
 * @package northline
 */

get_header(); ?>

    <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <h1 class="font-display text-3xl font-extrabold text-navy"><?php the_title(); ?></h1>
                    <div class="mt-6"><?php the_content(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p><?php esc_html_e( 'Nothing found.', 'northline' ); ?></p>
        <?php endif; ?>
    </div>

<?php
get_footer();
