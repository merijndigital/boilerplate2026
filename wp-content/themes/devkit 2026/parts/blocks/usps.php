<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<?php $usps = get_field( 'usps' ); ?>
<?php $section_title = get_field( 'title' ); ?>
<?php $section_subtitle = get_field( 'subtitle' ); ?>
<?php $type = get_field( 'type' ); ?>
<?php $type = $type ? $type : 'default'; ?>
<?php if ( $usps ) : ?>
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
					<div class="flex flex-wrap gap-5">
						<div class="grow-1">
						<?php
								get_template_part(
									'parts/partials/title',
									'',
									array(
										'title_tag'     => 'h2',
										'title'         => $section_title ? $section_title : get_the_title(),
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
				</div>

						<?php if ( 'custom' === $type ) : ?>
							<?php foreach ( $usps as $id ) : ?>
							<div class="col-span-12 lg:col-span-4">
								<?php
								get_template_part(
									'parts/items/usp-item',
									'',
									array(
										'content' => $id,
										'type'    => $type,
									)
								);
								?>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<?php foreach ( $usps as $id ) : ?>
							<div class="col-span-12 lg:col-span-4">
								<?php
								get_template_part(
									'parts/items/usp-item',
									'',
									array(
										'content' => $id,
										'type'    => $type,
									)
								);
								?>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>

			</div>
		</div>
	</section>
<?php endif; ?>
