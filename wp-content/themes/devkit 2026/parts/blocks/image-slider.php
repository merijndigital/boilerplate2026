<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<?php $images = get_field( 'images' ); ?>
<?php $section_title = get_field( 'title' ); ?>
<?php $section_subtitle = get_field( 'subtitle' ); ?>
<?php $image_display = get_field( 'image_display' ); ?>
<?php $image_display = $image_display ? $image_display : 'object-cover'; ?>
<?php if ( $images ) : ?>

<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
	<?php
	if ( isset( $block['anchor'] ) ) :
			echo esc_attr( $block['anchor'] );
endif;
	?>
">
	<div class="container">
		<div class="grid grid-cols-12 gap-builder">
			<div class="col-span-12 flex justify-between gap-5">
				<div class="grow-1">
					<?php
						get_template_part(
							'parts/partials/title',
							'',
							array(
								'title_tag'     => 'h2',
								'title'         => $section_title ? $section_title : '',
								'titleclass'    => ' ',
								'subtitle'      => $section_subtitle ? $section_subtitle : '',
								'subtitleclass' => 'text-lg',
							)
						);
					?>
				</div>
				<div class="grow-0 flex gap-5 h-fit">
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
						<button class="button swiper-button-prev-custom">prev</button>
					<button class="button swiper-button-next-custom">next</button>
				</div>
			</div>
			<div class="col-span-12">
				<div class="swiper swiper-imageslider overflow-visible! ">
					<div class="swiper-wrapper">
							<?php foreach ( $images as $image_id ) : ?>
								<div class="swiper-slide">
									<?php
										$size = 'large';
									if ( $image_id ) :
										?>
											<div class="image-container size-full relative flex h-[400px] flex-col justify-center overflow-hidden">
												<?php
												$attributes = array(
													'class' => $image_display . ' absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 max-h-[400px] size-full',
													'alt' => get_the_title( $image_id ),
													'title' => get_the_title( $image_id ),
													'loading' => 'lazy',
												);
												$image      = wp_get_attachment_image( $image_id, $size, false, $attributes );
												?>
												<?php echo wp_kses_post( $image ); ?>
											</div>
										<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="swiper-pagination"></div>

				</div>
			</div>
		</div>
	</div>
</section>

<?php endif; ?>
