<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<?php $video = get_field( 'video_url' ); ?>
<?php $video_thumbnail_overwrite = get_field( 'video_thumbnail_overwrite' ); ?>
<?php $section_title = get_field( 'title' ); ?>
<?php $section_subtitle = get_field( 'subtitle' ); ?>
<?php if ( $video ) : ?>

	<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
	<?php
	if ( isset( $block['anchor'] ) ) :
			echo esc_attr( $block['anchor'] );
endif;
	?>
	">
		<div class="container">
			<div class="grid grid-cols-12 gap-builder">
				<div class="col-span-12">
					<div class="video-container relative aspect-video z-10 block">
							<button type="button" class="video-thumb-btn absolute inset-0 size-full z-20 p-0 m-0 bg-transparent cursor-pointer flex">
								<div class="absolute left-1/2 bottom-1/2 -translate-x-1/2 translate-y-1/2 flex flex-col gap-5 pointer-events-none">
									<div class="button mx-auto">
										play
									</div>
									<?php
										get_template_part(
											'parts/partials/title',
											'',
											array(
												'title_tag' => 'h3',
												'title'    => $section_title ? $section_title : '',
												'titleclass' => ' text-white text-shadow-custom ',
												'subtitle' => $section_subtitle ? $section_subtitle : '',
												'subtitleclass' => 'text-lg text-white text-shadow-custom',
											)
										);
									?>
									</div>
									<?php if ( $video_thumbnail_overwrite ) : ?>
										<?php $video_thumbnail = wp_get_attachment_image_url( $video_thumbnail_overwrite, 'large' ); ?>
									<?php else : ?>
										<?php $video_thumbnail = get_video_thumbnail_url( $video ); ?>
									<?php endif; ?>
									<img class="transition-all object-cover w-full h-full" src="<?php echo esc_url( $video_thumbnail ); ?>" alt="<?php echo esc_attr( $section_title ? $section_title : 'videothumbnail' ); ?>">
							</button>
								<?php
								echo wp_kses(
									$video,
									array(
										'iframe' => array(
											'allow'       => true,
											'allowfullscreen' => true,
											'frameborder' => true,
											'height'      => true,
											'loading'     => true,
											'src'         => true,
											'title'       => true,
											'width'       => true,
										),
									)
								);
								?>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php endif; ?>
