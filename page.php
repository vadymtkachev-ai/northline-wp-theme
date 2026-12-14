<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'mx-auto max-w-3xl px-4 py-16 sm:px-6 md:py-24' ); ?>>
        <h1 class="font-display text-4xl font-extrabold tracking-tight text-navy text-balance sm:text-5xl"><?php the_title(); ?></h1>

        <div class="prose prose-lg mt-10 max-w-none prose-headings:font-display prose-headings:text-navy prose-a:text-accent hover:prose-a:text-accent-hover">
			<?php the_content(); ?>
        </div>
    </article>
<?php endwhile; ?>

<?php get_footer(); ?>
