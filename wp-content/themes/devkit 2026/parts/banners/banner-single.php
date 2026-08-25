<?php $post_type = get_post_type(); ?>

<?php if ( is_singular( 'posttype' ) ) : ?>


<?php else : ?>
	<h1>hello</h1>
	<!-- default single banner -->
	<section class="banner banner-single-<?php echo esc_attr( $post_type ); ?>">

		<div class="relative aspect-[3/2] w-full overflow-hidden md:aspect-[3/1]">
		<?php
			$size      = 'fullwidth';
			$classes   = 'absolute mb-4 size-full object-cover md:mb-0 valign';
			$image_url = get_the_post_thumbnail_url( get_the_ID(), $size );
			the_post_thumbnail( 'fullwidth', array( 'class' => $classes ) );
		?>
		</div>

		<div class="container">

		<?php
			get_template_part(
				'parts/partials/title',
				'',
				array(
					'title_tag'     => 'h1',
					'title'         => get_field( 'title' ) ? get_field( 'title' ) : get_the_title(),
					'titleclass'    => '',
					'subtitle'      => get_field( 'subtitle' ) ?? $post_type,
					'subtitleclass' => 'text-lg ',
				)
			);
		?>
		<?php if ( has_excerpt() ) : ?>
			<p class=" "><?php the_excerpt(); ?></p>
		<?php endif; ?>

		<?php
		if ( get_field( 'banner_image' ) ) :
			$image_id = get_field( 'banner_image' );
			else :
				$image_id = get_post_thumbnail_id();
			endif;

			$size = 'fullwidth';
			if ( $image_id ) :
				$image_display = 'object-contain';
				$attributes    = array(
					'class'   => $image_display . ' w-full xxx h-[calc(100% + 100px)] border ',
					'alt'     => get_the_title( $image_id ),
					'title'   => get_the_title( $image_id ),
					'loading' => 'eager',
				);
				$image         = wp_get_attachment_image( $image_id, $size, false, $attributes );
				echo wp_kses_post( $image );
			endif;
			?>

		</div>
	</section>
<?php endif; ?>
