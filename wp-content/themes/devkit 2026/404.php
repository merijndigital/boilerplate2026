<?php get_header(); ?>

<main>
	<section>
		<div class="flex flex-col gap-5 container">
			<?php $title = get_field( '404_title', 'options' ); ?>
			<?php if ( $title ) : ?>
				<h1 class="text-h1"><?php echo $title; ?></h1>
			<?php endif; ?>
			<?php $text = get_field( '404_text', 'options' ); ?>
			<?php if ( $text ) : ?>
				<?php echo $text; ?>
			<?php endif; ?>
			<a href="<?php echo home_url(); ?>" class="w-fit button">Home</a>
		</div>
	</section>
</main>

<?php get_footer(); ?>
