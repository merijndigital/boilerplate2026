
<section class="banner banner-simple ">
	<?php $banner_title = get_field( 'title' ); ?>
	<?php $banner_subtitle = get_field( 'subtitle' ); ?>
	<?php $banner_text = get_field( 'text' ); ?>
	<?php $buttonalignment = get_field( 'button_alignment' ); ?>
	<?php $buttonalignment = $buttonalignment ? $buttonalignment : 'justify-left'; ?>
	<?php $valign = get_field( 'vertical_alignment' ); ?>

	<div class="container">
		<div class="flex flex-col items-center justify-center ">
		<?php
			get_template_part(
				'parts/partials/title',
				'',
				array(
					'title_tag'     => 'h1',
					'title'         => $banner_title ? $banner_title : get_the_title(),
					'titleclass'    => ' max-w-full lg:max-w-[75%]',
					'subtitle'      => $banner_subtitle ? $banner_subtitle : '',
					'subtitleclass' => 'text-center text-lg',
				)
			);
			?>
			<?php if ( $banner_text ) : ?>
						<?php echo wp_kses_post( $banner_text ); ?>
			<?php endif; ?>
				<?php
				get_template_part(
					'parts/partials/buttons',
					'',
					array(
						'class'          => '',
						'containerclass' => $buttonalignment . '',
					)
				);
				?>
		</div>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="relative aspect-[3/2] w-full overflow-hidden md:aspect-[3/1]"  >
		<?php if ( $valign ) : ?>
			<style>
				.valign{
					object-position: 0 <?php echo esc_attr( (string) min( 100, max( 0, (float) $valign ) ) ); ?>%;
				}
			</style>
		<?php endif; ?>
		<?php
		$image_id      = get_post_thumbnail_id();
		$size          = 'fullwidth';
		$image_display = 'object-cover';
		$attributes    = array(
			'class'   => $image_display . ' absolute-center-center valign size-full',
			'alt'     => get_the_title( $image_id ),
			'title'   => get_the_title( $image_id ),
			'loading' => 'eager',
		);
		$image         = wp_get_attachment_image( $image_id, $size, false, $attributes );
		?>
			<?php echo wp_kses_post( $image ); ?>
		</div>
	<?php endif; ?>

</section>
