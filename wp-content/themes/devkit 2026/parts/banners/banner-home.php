<section class="banner banner-home mt-0  relative border border-purple-500">
		<div class="max-h-svh relative flex aspect-video min-h-[500px] w-full flex-col">
			<div class="size-full  absolute inset-0 overflow-hidden">
			<?php $video = get_field( 'video' ); ?>
			<?php $vertical_align = get_field( 'vertical_alignment' ); ?>
			<?php $banner_title = get_field( 'title' ); ?>
			<?php $banner_subtitle = get_field( 'subtitle' ); ?>
			<?php $banner_text = get_field( 'text' ); ?>
			<?php if ( $video ) : ?>
				<div class="video-container" data-video-src="<?php echo esc_url( $video ); ?>"></div>
			<?php endif; ?>

				<?php
					$image_id = get_post_thumbnail_id();
					$size     = 'fullwidth';
				if ( ! $image_id ) {
					$image_id = get_field( 'default_image', 'options' );
				}
				if ( $image_id ) :
					?>
					<?php if ( $vertical_align ) : ?>
						<style>
						.valign{
							object-position: 0 <?php echo esc_attr( (string) min( 100, max( 0, (float) $vertical_align ) ) ); ?>%;
						}
						</style>
					<?php endif; ?>
					<?php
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
				<?php endif; ?>

		<div class="absolute z-10 h-full w-full bg-gradient-to-r from-black to-transparent opacity-50 mix-blend-multiply"></div>
		</div>

		<div class="container h-full border">
		<div class="relative z-10 flex h-full grow flex-col justify-center text-white">
				<?php
					get_template_part(
						'parts/partials/title',
						'',
						array(
							'title_tag'     => 'h1',
							'title'         => $banner_title ? $banner_title : get_the_title(),
							'titleclass'    => '',
							'subtitle'      => $banner_subtitle ? $banner_subtitle : '',
							'subtitleclass' => 'text-lg ',
						)
					);
					?>
				<?php if ( $banner_text ) : ?>
					<?php echo wp_kses_post( $banner_text ); ?>
				<?php endif; ?>
			<?php
			$buttonalignment = get_field( 'button_alignment' ) ?? 'justify-left';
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
	</div>
	<a href="#scrolldown" class="button absolute left-1/2 -translate-x-1/2 bottom-0 translate-y-1/2 z-10">scrolldown</a>


</section>
<div id="scrolldown" class="span invisible"></div>
