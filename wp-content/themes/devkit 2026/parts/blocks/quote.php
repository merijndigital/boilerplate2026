<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<?php $quote = get_field( 'quote' ); ?>
<?php $author = get_field( 'author' ); ?>
<?php if ( $quote ) : ?>
<section class="<?php echo block_title_sanitized( $block ); ?> <?php echo block_bg_classes(); ?>" id="
	<?php
	if ( isset( $block['anchor'] ) ) :
		echo $block['anchor'];
endif;
	?>
">

	<div class="container">
		<div class="flex flex-col gap-y-12 px-6 lg:px-12">
			<?php if ( $quote ) : ?>
				<blockquote class="font-heading text-h4 lg:text-h3"><?php echo $quote; ?></blockquote>
			<?php endif; ?>
				<?php if ( $author ) : ?>
				<cite class="text-sm not-italic"><?php echo $author; ?></cite>
			<?php endif; ?>
		</div>
	</div>

</section>
<?php endif ?>
