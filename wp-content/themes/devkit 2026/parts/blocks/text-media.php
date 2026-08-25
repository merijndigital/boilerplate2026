<?php
$block            = is_array( $block ?? null ) ? $block : array();
$media_field      = get_field( 'media' );
$media            = is_string( $media_field ) && '' !== $media_field ? $media_field : 'image';
$text_side_field  = get_field( 'text_side' );
$textside         = is_string( $text_side_field ) && '' !== $text_side_field ? $text_side_field : 'right';
$video            = get_field( 'video_link' );
$video_image      = get_field( 'image' );
$image_display    = get_field( 'image_display' );
$image_display    = is_string( $image_display ) && '' !== $image_display ? $image_display : 'object-cover';
$text_valign      = get_field( 'text_vertical_align' );
$text_valign      = is_string( $text_valign ) && '' !== $text_valign ? $text_valign : 'center';
$section_title    = get_field( 'title' );
$section_subtitle = get_field( 'subtitle' );
$section_text     = get_field( 'text' );
?>

<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
<?php
if ( isset( $block['anchor'] ) ) :
		echo esc_attr( $block['anchor'] );
endif;
?>
">
	<div class="container grid grid-cols-12 gap-5">
		<div class="col-span-12 grid relative grid-cols-12 lg:col-span-6 
		<?php
		if ( 'left' === $textside ) :
			?>
			order-first lg:order-last <?php endif; ?>
<?php
if ( 'left' === $textside ) :
	echo 'fade-from-left';
else :
	echo 'fade-from-right';
endif;
?>
">
			<div class="col-span-12">
					<?php if ( 'video' === $media ) : ?>
						<!-- VIDEO -->
						<?php if ( $video ) : ?>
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
									<?php if ( $video_image ) : ?>
										<?php $video_thumbnail = wp_get_attachment_image_url( $video_image, 'large' ); ?>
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
												'allow'   => true,
												'allowfullscreen' => true,
												'frameborder' => true,
												'height'  => true,
												'loading' => true,
												'src'     => true,
												'title'   => true,
												'width'   => true,
											),
										)
									);
									?>
							</div>
					<?php endif; ?>
				<?php else : ?>
						<!-- IMAGE -->
						<?php
						$image_id = get_field( 'image' );
						$size     = 'large';
						if ( $image_id ) :
							?>
							<div class="image-container size-full relative flex min-h-[400px] flex-col justify-center overflow-hidden">
								<?php
								$attributes = array(
									'class'   => $image_display . ' absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 max-h-[600px] ',
									'alt'     => get_the_title( $image_id ),
									'title'   => get_the_title( $image_id ),
									'loading' => 'lazy',
								);
								$image      = wp_get_attachment_image( $image_id, $size, false, $attributes );
								?>
								<?php echo wp_kses_post( $image ); ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>
			</div>
		</div>

		<div class="col-span-12 justify-center flex flex-col gap-y-5 lg:gap-y-10 lg:col-span-6 
		<?php
		if ( 'left' === $textside ) :
			?>
			order-last lg:order-first 
			<?php
else :
	?>
			order-last<?php endif; ?> ">
				<div class="flex flex-col 
				<?php
				if ( 'top' === $text_valign ) :
					echo 'justify-top';
	elseif ( 'bottom' === $text_valign ) :
		echo 'justify-bottom';
else :
	echo 'justify-center';
endif;
?>
">

			<?php
					$titleclass    = '';
					$subtitleclass = '';
						get_template_part(
							'parts/partials/title',
							'',
							array(
								'title_tag'     => 'h3',
								'title'         => $section_title ? $section_title : '',
								'titleclass'    => '',
								'subtitle'      => $section_subtitle ? $section_subtitle : '',
								'subtitleclass' => 'text-lg ',
							)
						);
						?>

					<?php if ( $section_text ) : ?>
						<div class="user-content">
							<?php echo wp_kses_post( $section_text ); ?>
						</div>
					<?php endif; ?>

				<?php
				get_template_part(
					'parts/partials/buttons',
					'',
					array(
						'class'          => '',
						'containerclass' => 'justify-left ',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>
