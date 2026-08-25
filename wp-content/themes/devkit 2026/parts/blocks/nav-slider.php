<?php $cards = get_field( 'cards' ); ?>
<?php $section_title = get_field( 'title' ); ?>
<?php $section_subtitle = get_field( 'subtitle' ); ?>
<?php if ( $cards ) : ?>

	<section class="overflow-x-hidden" >
		<div class="container overflow-x-visible">
			<div class="flex flex-wrap gap-5">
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
				<div class="grow-0">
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
			<?php if ( have_rows( 'cards' ) ) : ?>
				<div class="swiper navswiper-main ">
					<div class="swiper-wrapper">
						<?php
						while ( have_rows( 'cards' ) ) :
							the_row();
							?>
							<div class="swiper-slide w-full flex-row overflow-hidden rounded-custom bg-white">
								<div class="flex w-full flex-col md:flex-row">
									<div class="relative h-full min-h-[300px] w-full bg-primary md:order-2 md:min-h-[500px] md:w-1/2">
										<?php
											$image = get_sub_field( 'image' );
											$size  = 'large';
										if ( $image ) {
											$image_url   = wp_get_attachment_image_url( $image, $size );
											$image_title = get_the_title( $image );
										} else {
											$defaultimageid = get_field( 'default_image', 'options' );
											$image_data     = wp_get_attachment_image_src( $defaultimageid, $size );
											$image_url      = $image_data[0];
											$image_title    = 'default image';
										}
										?>
										<img class="absolute size-full object-cover" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_title ); ?>">
									</div>
									<div class="flex w-full flex-col gap-y-10 px-6 py-8 md:order-1 md:w-1/2 md:p-14">
										<div class="grow">
											<?php
												get_template_part(
													'parts/partials/title',
													'',
													array(
														'title_tag'     => 'h4',
														'title'         => get_sub_field( 'title' ) ? get_sub_field( 'title' ) : get_sub_field( 'nav_title' ),
														'titleclass'    => ' ',
														'subtitle'      => get_sub_field( 'subtitle' ) ? get_sub_field( 'subtitle' ) : '',
														'subtitleclass' => 'text-lg',
													)
												);
											?>
										</div>
										<div class="grow-0">
												<?php $cardcontent = get_sub_field( 'card_content' ); ?>
												<?php if ( $cardcontent ) : ?>
												<div class="text-white"><?php echo wp_kses_post( $cardcontent ); ?></div>
												<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
				</div>
				<div class="swiper navswiper-nav overflow-visible! ">
					<div class="swiper-wrapper ">
						<?php
						while ( have_rows( 'cards' ) ) :
							the_row();
							?>
							<div class="swiper-slide cursor-pointer p-4 pb-5">
								<?php
									get_template_part(
										'parts/partials/title',
										'',
										array(
											'title_tag'  => 'h4',
											'title'      => get_sub_field( 'nav_title' ) ? get_sub_field( 'nav_title' ) : '',
											'titleclass' => ' ',
											'subtitle'   => get_sub_field( 'nav_subtitle' ) ? get_sub_field( 'nav_subtitle' ) : '',
											'subtitleclass' => 'text-lg',
										)
									);
								?>
							</div>
						<?php endwhile; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
