<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<?php $quote = get_field( 'quote' ); ?>
<?php $author = get_field( 'author' ); ?>
<?php if ( $quote ) : ?>
<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
	<?php
	if ( isset( $block['anchor'] ) ) :
			echo esc_attr( $block['anchor'] );
endif;
	?>
">

	<div class="container">
		<div class="flex flex-col gap-y-12 px-6 lg:px-12">
			<blockquote class="font-heading text-h4 lg:text-h3"><?php echo wp_kses_post( $quote ); ?></blockquote>
				<?php if ( $author ) : ?>
				<cite class="text-sm not-italic"><?php echo esc_html( $author ); ?></cite>
			<?php endif; ?>
		</div>
	</div>

</section>
<?php endif ?>
