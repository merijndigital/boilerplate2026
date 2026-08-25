<?php
$block         = is_array( $block ?? null ) ? $block : array();
$text_display  = get_field( 'text_display' );
$text_display  = is_string( $text_display ) && '' !== $text_display ? $text_display : 'wide';
$columns       = get_field( 'columns' );
$columns       = is_int( $columns ) ? $columns : 1;
$anchor        = is_string( $block['anchor'] ?? null ) ? $block['anchor'] : '';
$section_class = trim( block_title_sanitized( $block ) . ' ' . block_bg_classes() );
$text_content  = get_field( 'text' );
?>

<section class="<?php echo esc_attr( $section_class ); ?>" id="<?php echo esc_attr( $anchor ); ?>">
	<div class="container">
		<div class="grid grid-cols-12 gap-5">
			<div class="col-span-12  grid-cols-12
			<?php
			if ( 'wide' === $text_display ) :
				?>
				lg:col-span-12
				<?php
				else :
					?>
					lg:col-span-10 lg:col-start-2<?php endif; ?>">

					<?php
							$section_title  = get_field( 'title' ) ?? '';
							$title_class    = '';
							$subtitle       = get_field( 'subtitle' ) ?? '';
							$subtitle_class = '';
							get_template_part(
								'parts/partials/title',
								'',
								array(
									'title_tag'     => 'h2',
									'title'         => $section_title,
									'titleclass'    => $title_class,
									'subtitle'      => $subtitle,
									'subtitleclass' => $subtitle_class,
								)
							);
							?>
						<?php if ( is_string( $text_content ) && '' !== $text_content ) : ?>
							<div class="user-content columns-1 gap-10
							<?php
							if ( 2 === $columns ) :
								?>
								lg:columns-2<?php endif; ?>">
								<?php echo wp_kses_post( $text_content ); ?>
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
	</section>
