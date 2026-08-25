<?php
	$style = get_field( 'style' );
if ( is_singular( 'news' ) ) :
	get_template_part( 'parts/banners/banner-single' );
	elseif ( 'custom' === $style ) :
			get_template_part( 'parts/banners/banner-custom' );
		elseif ( 'home' === $style ) :
			get_template_part( 'parts/banners/banner-home' );
		else :
			//simple
			get_template_part( 'parts/banners/banner-simple' );
	endif;
