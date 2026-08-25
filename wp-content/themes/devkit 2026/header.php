<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<!-- <meta http-equiv="x-ua-compatible" content="ie=edge"> -->

	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>
	<?php
	if ( function_exists( 'is_tag' ) && is_tag() ) {
		echo 'Tag Archive for &quot;' . single_tag_title( '', false ) . '&quot; - ';
	} elseif ( is_archive() ) {
		wp_title( '' );
		echo ' Archive - ';
	} elseif ( is_search() ) {
		echo 'Search for &quot;' . get_search_query() . '&quot; - ';
	} elseif ( ! is_404() && ( is_single() || is_page() ) && ! is_front_page() ) {
		wp_title( '' );
		echo ' - ';
	} elseif ( is_404() ) {
		echo 'Not Found - ';
	}
	if ( is_home() || is_front_page() ) {
		bloginfo( 'name' );
		echo ' - ';
		bloginfo( 'description' );
	} else {
		bloginfo( 'name' );
	}
	?>
	</title>
	<meta name="description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'text-base font-body relative' ); ?>  >

<?php
// if (has_blocks()) {
//     $blocks = parse_blocks(get_the_content());
//     foreach ($blocks as $block) {
//         if ($block['blockName'] === 'acf/banner') {
//             if (isset($block['attrs']['data']['stylenew']) && (($block['attrs']['data']['stylenew'] === 'home' ) || ($block['attrs']['data']['stylenew'] === 'large' ))) {
//                  $headerstyle = 'header-transparent';
//                 // echo $block['attrs']['data']['stylenew'] ;
//                 // echo isset($block['attrs']['data']['stylenew']);

//             }
//         }
//     }
// }
// echo $headerstyle;
?>
<header id="header" class="bg-primary/50 absolute stickynav">
	<div id="header-top" class="bg-primary/60 text-white">
		<div class="container container-full">
			<div class="flex gap-5-lg justify-between">
				<nav class="menu grow-0">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'top_nav',
							'menu_class'     => 'flex gap-4', // Add your desired classes for styling
							'container'      => '', // Don't wrap in a div
							'fallback_cb'    => false, // Don't show a fallback menu if not set

						)
					);
					?>
				</nav>
				<div class="grow-0">
link
				</div>
			</div>
		</div>
	</div>
	<div id="header-main">
		<div class="container-full container flex items-center justify-between">
			<a class="" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" >
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> Logo" width="150px">
			</a>

			<nav class="menu menu-dropdown hidden lg:block">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'main_nav',
						'menu_class'     => 'flex gap-4', // Add your desired classes for styling
						'container'      => '', // Don't wrap in a div
						'fallback_cb'    => false, // Don't show a fallback menu if not set
					)
				);
				?>
			</nav>
			<button id="mobile-menu-button" class=" flex gap-5 items-center lg:hidden">
			menu
			<div class="bg-primary size-11 rounded-full relative icon-button">
				<div class="icon-container aspect-square size-3.5 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
					<span></span>
					<span></span>
					<span></span>
				</div>
				</div>
			</button>

		</div>
	</div>


</header>

<?php get_template_part( 'parts/partials/mobile-menu', '', array() ); ?>
