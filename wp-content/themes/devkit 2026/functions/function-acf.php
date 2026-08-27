<?php

/**
 * Store ACF field groups, post types, taxonomies, and options pages in the theme.
 *
 * @return string
 */
function devkit_acf_json_save_path() {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'devkit_acf_json_save_path' );

/**
 * Load version-controlled ACF definitions from the theme.
 *
 * @param array<int, string> $paths Existing ACF JSON load paths.
 * @return array<int, string>
 */
function devkit_acf_json_load_paths( $paths ) {
	$theme_path = devkit_acf_json_save_path();

	if ( ! in_array( $theme_path, $paths, true ) ) {
		$paths[] = $theme_path;
	}

	return $paths;
}
add_filter( 'acf/settings/load_json', 'devkit_acf_json_load_paths' );

// Register ACF block types
if ( function_exists( 'acf_register_block_type' ) ) {
	add_action( 'acf/init', 'register_acf_block_types' );
}


// Styling of gutenberg
function editor_setup_style() {
	add_theme_support( 'editor-styles' );
	add_editor_style(
		array(
			'assets/fonts/fontawesome/css/all.min.css',
			'style.css',
			'assets/styling/backend.css',
		)
	);
}
add_action( 'after_setup_theme', 'editor_setup_style' );

add_action( 'admin_enqueue_scripts', 'load_admin_style' );

function load_admin_style() {
	wp_enqueue_style( 'admin_css', get_template_directory_uri() . '/assets/styling/backend.css', array(), '1.0.0' );
}

// Filter block categories when post is provided
function filter_block_categories_when_post_provided( $block_categories, $editor_context ) {
	if ( ! empty( $editor_context->post ) ) {
		$block_categories[] = array(
			'slug'  => 'blocks',
			'title' => __( 'Block content', 'custom-plugin' ),
			'icon'  => null,
		);
		$block_categories[] = array(
			'slug'  => 'posts',
			'title' => __( 'Post content', 'custom-plugin' ),
			'icon'  => null,
		);
	}
	return $block_categories;
}
add_filter( 'block_categories_all', 'filter_block_categories_when_post_provided', 10, 2 );




// Register ACF block types
function register_acf_block_types() {
	$blocks = array(
		array(
			'title'    => 'Banner',
			'icon'     => 'cover-image',
			'template' => 'parts/banners/banner-index.php',
		),
		array(
			'title'    => 'Text',
			'icon'     => 'text',
			'template' => 'parts/blocks/text.php',
		),
		array(
			'title'    => 'Text and media',
			'icon'     => 'admin-media',
			'template' => 'parts/blocks/text-media.php',
		),
		array(
			'title'    => 'Image slider',
			'icon'     => 'leftright',
			'template' => 'parts/blocks/image-slider.php',
		),
		array(
			'title'    => 'Nav slider',
			'icon'     => 'leftright',
			'template' => 'parts/blocks/nav-slider.php',
		),
		array(
			'title'    => 'Video',
			'icon'     => 'video-alt3',
			'template' => 'parts/blocks/video.php',
		),
		array(
			'title'    => 'CTA',
			'icon'     => 'megaphone',
			'template' => 'parts/blocks/cta.php',
		),
		array(
			'title'    => 'USPs',
			'icon'     => 'list-view',
			'template' => 'parts/blocks/usps.php',
			'supports' => array( 'anchor' => true ),
		),
		array(
			'title'    => 'Tabs',
			'icon'     => 'table-row-after',
			'template' => 'parts/blocks/tabs.php',
		),
		array(
			'title'    => 'Accordion',
			'icon'     => 'menu-alt',
			'template' => 'parts/blocks/accordion.php',
		),
		array(
			'title'    => 'Accordion with tabs',
			'icon'     => 'menu-alt',
			'template' => 'parts/blocks/accordion-with-tabs.php',
		),
		array(
			'title'    => 'Logos',
			'icon'     => 'ellipsis',
			'template' => 'parts/blocks/logos.php',
		),

		array(
			'title'    => 'Cards',
			'icon'     => 'screenoptions',
			'template' => 'parts/blocks/cards.php',
		),
		array(
			'title'    => 'Quote',
			'icon'     => 'format-quote',
			'template' => 'parts/blocks/quote.php',
		),
		array(
			'title'    => 'Contact',
			'icon'     => 'phone',
			'template' => 'parts/blocks/contact.php',
		),
		array(
			'title'    => 'News',
			'icon'     => 'admin-post',
			'template' => 'parts/blocks/news.php',
			'category' => 'posts',
		),
		array(
			'title'    => 'Form',
			'icon'     => 'email',
			'template' => 'parts/blocks/form.php',
		),

	);

	foreach ( $blocks as $block ) {
		$block = array_merge(
			array(
				'category'          => 'blocks',
				'supports'          => array(),
				'acf_block_version' => 3,
			),
			$block
		);

		acf_register_block_type(
			array(
				'name'              => sanitize_title( $block['title'] ),
				'title'             => $block['title'],
				'category'          => $block['category'],
				'render_template'   => $block['template'],
				'mode'              => 'edit',
				'icon'              => $block['icon'],
				'supports'          => $block['supports'],
				'acf_block_version' => $block['acf_block_version'],

			)
		);
	}
}

// Filter allowed block types
function wpdocs_allowed_post_type_blocks( $allowed_block_types, $editor_context ) {

	if ( isset( $editor_context->post ) && isset( $editor_context->post->post_type ) ) {
		if ( 'news' === $editor_context->post->post_type ) {
			return array(
				// 'acf/newsletter'
			);
		} elseif ( 'posttypename' === $editor_context->post->post_type ) {
			return array(

				'acf/banner',
			);
		} else {
			return array(
				'acf/banner',
				'acf/text',
				'acf/text-and-media',
				'acf/cards',
				'acf/cta',
				'acf/image-slider',
				'acf/quote',
				'acf/usps',
				'acf/tabs',
				'acf/accordion',
				'acf/accordion-with-tabs',
				'acf/form',

				'acf/news',
				'acf/logos',
				'acf/video',

				'acf/nav-slider',

			);
		}
	} else {
		return $allowed_block_types;
	}
}

add_filter( 'allowed_block_types_all', 'wpdocs_allowed_post_type_blocks', 10, 2 );

// Styling of Gutenberg
function gb_gutenberg_admin_styles() {
	echo '
    <style>
        .wp-block {
            max-width: 1080px;
        }
        .wp-block[data-align="wide"] {
            max-width: 1080px;
        }
        .wp-block[data-align="full"] {
            max-width: none;
        }
    </style>
    ';
}

add_action( 'admin_head', 'gb_gutenberg_admin_styles' );
