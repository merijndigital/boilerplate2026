<?php
$args    = is_array( $args ?? null ) ? $args : array();
$item_id = $args['content'] ?? null;
if ( ! is_int( $item_id ) && ! is_string( $item_id ) ) {
	return;
}
?>

<a href="<?php echo esc_url( get_permalink( $item_id ) ); ?>" class="bg-primary/10 flex h-full flex-col p-custom">
	<?php
	$image_id = get_post_thumbnail_id( $item_id );

	if ( ! $image_id ) {
		$image_id = get_field( 'default_image', 'options' );
	}
	if ( $image_id ) :
		?>
		<div class="image-container size-full relative flex h-[200px] overflow-hidden">
			<?php
			$image_display = 'object-cover';
			$size          = 'mediumlarge';
			$attributes    = array(
				'class'   => $image_display . ' absolute-center-center w-full',
				'alt'     => get_the_title( $image_id ),
				'title'   => get_the_title( $image_id ),
				'loading' => 'lazy',
			);
			$image         = wp_get_attachment_image( $image_id, $size, false, $attributes );
			?>
			<?php echo wp_kses_post( $image ); ?>
		</div>
		<h3><?php echo esc_html( get_the_title( $item_id ) ); ?></h3>
		<?php $excerpt = get_the_excerpt( $item_id ); ?>
		<?php if ( $excerpt ) : ?>
			<p><?php echo wp_kses_post( $excerpt ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
	<div class="button">lees meer</div>
</a>
