<?php
$args          = is_array( $args ?? null ) ? $args : array();
$title         = is_scalar( $args['title'] ?? null ) ? (string) $args['title'] : '';
$titleclass    = is_string( $args['titleclass'] ?? null ) ? $args['titleclass'] : '';
$subtitle      = is_scalar( $args['subtitle'] ?? null ) ? (string) $args['subtitle'] : '';
$subtitleclass = is_string( $args['subtitleclass'] ?? null ) ? $args['subtitleclass'] : '';
$title_tag     = is_string( $args['title_tag'] ?? null ) ? strtolower( $args['title_tag'] ) : 'h2';
$title_tag     = in_array( $title_tag, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ? $title_tag : 'h2';
?>

<?php if ( $title ) : ?>
	<<?php echo esc_attr( $title_tag ); ?> class="<?php echo esc_attr( $titleclass ); ?>"><?php echo wp_kses_post( $title ); ?></<?php echo esc_attr( $title_tag ); ?>>
<?php endif; ?>
<?php if ( $subtitle ) : ?>
	<span class="<?php echo esc_attr( $subtitleclass ); ?>"><?php echo wp_kses_post( $subtitle ); ?></span>
<?php endif; ?>
