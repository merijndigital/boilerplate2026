<?php
$args              = $args ?? array();
	$title         = $args['title'];
	$titleclass    = $args['titleclass'];
	$subtitle      = $args['subtitle'];
	$subtitleclass = $args['subtitleclass'];
	$title_tag     = isset( $args['title_tag'] ) ? $args['title_tag'] : 'h2';
?>

<?php if ( $title ) : ?>
	<<?php echo $title_tag; ?> class="<?php echo $titleclass; ?>"><?php echo $title; ?></<?php echo $title_tag; ?>>
<?php endif; ?>
<?php if ( $subtitle ) : ?>
	<span class="<?php echo $subtitleclass; ?>"><?php echo $subtitle; ?></span>
<?php endif; ?>