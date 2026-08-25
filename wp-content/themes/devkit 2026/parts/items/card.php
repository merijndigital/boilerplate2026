<?php
$args    = is_array( $args ?? null ) ? $args : array();
$content = $args['content'] ?? null;
if ( ! is_array( $content ) ) {
	return;
}

$card_title = is_string( $content['title'] ?? null ) ? $content['title'] : '';
$image_src  = is_int( $content['image'] ?? null ) ? $content['image'] : 0;
$card_color = is_string( $content['card_color'] ?? null ) ? $content['card_color'] : '';
$size       = 'large';
$image      = $image_src ? wp_get_attachment_image( $image_src, $size, false, array( 'class' => 'image  object-cover absolute size-full -bottom-[1px] ' ) ) : '';
$card_link  = is_array( $content['link'] ?? null ) ? $content['link'] : null;

$link_url    = '';
$link_title  = '';
$link_target = '_self';
if ( $card_link && isset( $card_link['url'], $card_link['title'] ) ) {
	$link_url        = is_string( $card_link['url'] ) ? $card_link['url'] : '';
		$link_title  = is_string( $card_link['title'] ) ? $card_link['title'] : '';
		$link_target = isset( $card_link['target'] ) && is_string( $card_link['target'] ) && '' !== $card_link['target'] ? $card_link['target'] : '_self';
		$link_target = in_array( $link_target, array( '_blank', '_self', '_parent', '_top' ), true ) ? $link_target : '_self';
}
?>

	<div  class="flex overflow-hidden flex-col gap-6 lg:gap-12 h-full
	<?php
	if ( 'darkblue' === $card_color ) :
		echo 'text-white';
else :
	echo 'text-black';
endif;
?>
bg-<?php echo esc_attr( $card_color ); ?> rounded-lg" >

		<div class="flex grow flex-col justify-between gap-12 px-6 pt-8 lg:px-12 lg:pt-12">

			<h3 class="text-h5 lg:text-h4"><?php echo esc_html( $card_title ); ?></h3>

			<?php if ( $card_link ) : ?>
				<a class="button e block w-fit" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
			<?php endif; ?>

		</div>
		<div class="relative aspect-square w-full shrink">
				<?php echo wp_kses_post( $image ); ?>
		</div>

	</div>
