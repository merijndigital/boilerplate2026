<?php get_header(); ?>

<main>

	<?php if ( ! has_block( 'acf/banner' ) ) : ?>
		<?php get_template_part( 'parts/banners/banner-index' ); ?>
		<?php endif; ?>

	<?php the_content(); ?>

</main>

<?php get_footer(); ?>
