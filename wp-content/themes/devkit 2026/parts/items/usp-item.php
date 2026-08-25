<?php
$args    = is_array( $args ?? null ) ? $args : array();
$item_id = $args['content'] ?? 0;
?>

<div class="bg-primary/50 h-full">

	<?php
	$image_id = get_post_thumbnail_id( $item_id );

	if ( $image_id ) :
		?>
			<div class="image-container size-full relative flex h-[200px] overflow-hidden">
				<?php
				$size          = 'mediumlarge';
				$image_display = 'object-cover';
				$attributes    = array(
					'class'   => $image_display . ' absolute-center-center w-full ',
					'alt'     => get_the_title( $image_id ),
					'title'   => get_the_title( $image_id ),
					'loading' => 'lazy',
				);
				$image         = wp_get_attachment_image( $image_id, $size, false, $attributes );
				?>
				<?php echo wp_kses_post( $image ); ?>
				</div>
		<?php endif; ?>
		<div class="p-custom">
		<?php $icon = get_field( 'icon', $item_id ); ?>
		<?php if ( $icon ) : ?>
			<span class="text-h4 text-primary bg-primary/50  h-10! flex items-center justify-center aspect-square  "><?php echo wp_kses_post( $icon ); ?></span>
		<?php endif; ?>
		<?php
			get_template_part(
				'parts/partials/title',
				'',
				array(
					'title_tag'     => 'h3',
					'title'         => get_field( 'title', $item_id ) ?? get_the_title( $item_id ),
					'titleclass'    => ' ',
					'subtitle'      => get_field( 'subtitle', $item_id ) ?? '',
					'subtitleclass' => 'text-lg',
				)
			);
			?>

		<?php $text = get_field( 'text', $item_id ); ?>
		<?php if ( $text ) : ?>
			<p class=""><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		</div>
</div>
