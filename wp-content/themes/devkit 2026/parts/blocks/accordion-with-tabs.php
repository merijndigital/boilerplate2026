<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<?php $tabs = get_field( 'tabs' ); ?>
<?php $section_title = get_field( 'title' ); ?>
<?php $section_subtitle = get_field( 'subtitle' ); ?>
<?php if ( $tabs ) : ?>
	<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
	<?php
	if ( isset( $block['anchor'] ) ) :
			echo esc_attr( $block['anchor'] );
endif;
	?>
	">
		<div class="container">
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
			<div class="tab-container grid grid-cols-12 gap-builder">
				<div class="col-span-6">
					<?php if ( have_rows( 'tabs' ) ) : ?>
						<div class="tab-link-container flex gap-5 ">
							<?php
							$i = 0;
							while ( have_rows( 'tabs' ) ) :
								the_row();
								?>

									<button type="button" class="p-5 tab-link" data-tab-id="tab-<?php echo esc_attr( (string) $i ); ?>"><?php echo esc_html( get_sub_field( 'tab_title' ) ); ?></button>
														<?php
														++$i;
endwhile;
							?>
						</div>
					<?php endif; ?>
				</div>
				<div class="col-span-6">
					<?php if ( have_rows( 'tabs' ) ) : ?>
						<div class="tab-content-container">
							<?php
							$j = 0;
							while ( have_rows( 'tabs' ) ) :
								the_row();
								?>

									<div id="tab-<?php echo esc_attr( (string) $j ); ?>" class="tab-content" data-tab-id="tab-<?php echo esc_attr( (string) $j ); ?>">
																<?php if ( have_rows( 'accordion' ) ) : ?>
					<ul class="col-span-12 accordion-container" >
																	<?php
																	$i = 0;
																	while ( have_rows( 'accordion' ) ) :
																		the_row();
																		?>
																		<?php
																												$accordion_title   = get_sub_field( 'title' );
																												$accordion_content = get_sub_field( 'content' );
																		if ( ! empty( $accordion_title ) && ! empty( $accordion_content ) ) :
																			?>
						<li class="accordion-item border" id="accordion-item-<?php echo esc_attr( (string) $i ); ?>">
								<button type="button" class="flex gap-builder accordion-link justify-between w-full p-custom">
								<span><?php echo esc_html( $accordion_title ); ?></span>
									<div class="aspect-square border size-10 relative icon-button">
										<div class="icon-container  size-3.5 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
										</div>
									</div>
								</button>
								<div class="accordion-content">
									<div class="user-content p-custom">
																				<?php echo wp_kses_post( $accordion_content ); ?>
									</div>
								</div>
							</li>
																			<?php
							endif;
																		++$i;
																		?>
							<?php endwhile; ?>
						</ul>
					<?php endif; ?>
								</div>
								<?php
								++$j;
endwhile;
							?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>
