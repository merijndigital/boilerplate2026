<?php get_header(); ?>

<main>
	<section>
		<div class="flex flex-col gap-5 container">
			<?php $error_title = get_field( '404_title', 'options' ); ?>
			<?php if ( $error_title ) : ?>
				<h1 class="text-h1"><?php echo esc_html( $error_title ); ?></h1>
			<?php endif; ?>
			<?php $text = get_field( '404_text', 'options' ); ?>
			<?php if ( $text ) : ?>
				<?php echo wp_kses_post( $text ); ?>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="w-fit button">Home</a>
		</div>
	</section>
</main>

<?php get_footer(); ?>
