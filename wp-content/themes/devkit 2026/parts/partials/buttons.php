<?php
$args           = $args ?? array();
$class          = is_string( $args['class'] ?? null ) ? $args['class'] : '';
$containerclass = is_string( $args['containerclass'] ?? null ) ? $args['containerclass'] : '';
$buttons        = get_field( 'buttons' );

if ( is_array( $buttons ) && array() !== $buttons ) : ?>
		<div class="flex flex-wrap gap-5 <?php echo esc_attr( $containerclass ); ?>">
		<?php
		foreach ( $buttons as $button_row ) :
			if ( ! is_array( $button_row ) ) {
				continue;
			}
			?>

			<?php
			$style           = is_string( $button_row['style'] ?? null ) && '' !== $button_row['style'] ? $button_row['style'] : 'primary';
				$button_link = $button_row['button'] ?? null;
			if ( is_array( $button_link ) && isset( $button_link['url'], $button_link['title'] ) ) :
					$link_url    = $button_link['url'];
					$link_title  = $button_link['title'];
					$link_target = isset( $button_link['target'] ) && is_string( $button_link['target'] ) && '' !== $button_link['target'] ? $button_link['target'] : '_self';
					$link_target = in_array( $link_target, array( '_blank', '_self', '_parent', '_top' ), true ) ? $link_target : '_self';
				?>

					<a class="button  button-<?php echo esc_attr( $style ); ?> <?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
					<?php echo esc_html( $link_title ); ?>
				</a>

				<?php
			endif;
		endforeach;
		?>
	</div>
<?php endif; ?>
