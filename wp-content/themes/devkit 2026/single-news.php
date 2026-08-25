<?php get_header(); ?>

<main>
	<?php if ( ! has_block( 'acf/banner' ) ) : ?>
		<?php get_template_part( 'parts/banners/banner-index' ); ?>
	<?php endif; ?>

	<?php the_content(); ?>

	<?php
	get_template_part(
		'parts/partials/related-news',
		'',
		array(
			'related_count' => 4,
			'taxonomy'      => 'news_category',
		)
	);
	?>

</main>

<?php get_footer(); ?>
