<?php
// CUSTOM FUNCTIONS

/* REGISTER NAV MENU'S */
register_nav_menus(
	array(
		'main_nav'         => 'Main Header menu',
		'top_nav'          => 'Top Header menu',
		'mobile_nav'       => 'Mobile menu',
		'footer_nav'       => 'Footer menu',
		'footer_lower_nav' => 'Footer Lower menu',
	)
);

/* THUMBNAILS FOR POSTS */
if ( function_exists( 'add_theme_support' ) ) {
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'acf', 75, 75, true );
	// add_image_size( 'thumbnail', 100, 100, false );
	add_image_size( 'small', 250, 250, false );
	// add_image_size( 'medium', 500, 500, false );
	// add_image_size( 'square', 750, 750, true );
	add_image_size( 'mediumlarge', 750, 750, false );
	// add_image_size( 'large', 1024, 1024, false );
	add_image_size( 'fullwidth', 1920, 1080, false );
	// add_image_size( 'cropped', 1920, 1080, true );
}

/* OPTIONS PAGES */
if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'position'   => 59,
			'page_title' => 'Options',
		)
	);
	// acf_add_options_sub_page('General');
}




/* -- ADD COVER BLOCK AS DEFAULT TO PAGES */
function custom_register_banner_template() {
	$post_type_object           = get_post_type_object( 'page' );
	$post_type_object->template = array(
		array( 'acf/banner' ),
	);
	// $post_type_object->template_block = 'all';
}
add_action( 'init', 'custom_register_banner_template' );

/* -- ADD COVER BLOCK AS DEFAULT TO POSTS */
// function slug_post_type_template()
// {
//     $page_type_object = get_post_type_object('post');
//     $page_type_object->template = [
//         ['acf/coverpost'],
//     ];
// }
// add_action('init', 'slug_post_type_template');



/* -- ADD CUSTOM LOGO */
add_theme_support( 'custom-logo' );

function themename_custom_logo_setup() {
	$defaults = array(
		'height'               => 100,
		'width'                => 400,
		'flex-height'          => true,
		'flex-width'           => true,
		'header-text'          => array( 'site-title', 'site-description' ),
		'unlink-homepage-logo' => true,
	);
	add_theme_support( 'custom-logo', $defaults );
}

/* -- CREATE FORM FIELD FOR FORM BLOCK */
// function acf_populate_gf_forms_ids( $field ) {
//  if ( class_exists( 'GFFormsModel' ) ) {
//      $choices = [];
//      foreach ( \GFFormsModel::get_forms() as $form ) {
//          $choices[ $form->id ] = $form->title;
//      }
//      $field['choices'] = $choices;
//  }
//  return $field;
// }
// return $field;
// }
// add_filter( 'acf/load_field/name=form', 'acf_populate_gf_forms_ids' );

// add_filter( 'gform_menu_position', 'my_gform_menu_position' );
// function my_gform_menu_position( $position ) {
//     return 50;
// }

/* -- DISABLE WordPress EVENTS AND NEWS WIDGET FROM THE DASHBOARD */
add_action(
	'wp_dashboard_setup',
	function () {
		// remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
		remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	}
);



/* -- COMMENTS */
add_action(
	'admin_init',
	function () {
		// Redirect any user trying to access comments page
		global $pagenow;
		if ( 'edit-comments.php' === $pagenow ) {
			wp_safe_redirect( admin_url() );
			exit;
		}
		// Remove comments metabox from dashboard
		remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
		// Disable support for comments and trackbacks in post types
		foreach ( get_post_types() as $post_type ) {
			if ( post_type_supports( $post_type, 'comments' ) ) {
				remove_post_type_support( $post_type, 'comments' );
				remove_post_type_support( $post_type, 'trackbacks' );
			}
		}
	}
);

/* -- CLOSE COMMENTS ON THE FRONT-END */
add_filter( 'comments_open', '__return_false', 20, 0 );
add_filter( 'pings_open', '__return_false', 20, 0 );
/* -- HIDE EXISTING COMMENTS */
add_filter( 'comments_array', '__return_empty_array', 10, 0 );
/* -- REMOVE COMMENTS PAGE IN MENU */
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' );
	}
);
/* -- REMOVE COMMENTS LINKS FROM ADMIN BAR */
add_action(
	'init',
	function () {
		if ( is_admin_bar_showing() ) {
			remove_action( 'admin_bar_menu', 'wp_admin_bar_comments_menu', 60 );
		}
	}
);

// REMOVE LOGO AND COMMENTS FROM ADMIN BAR
function example_admin_bar_remove_logo_and_comments() {
	global $wp_admin_bar;
	// Remove WordPress logo
	$wp_admin_bar->remove_menu( 'wp-logo' );
	// Remove Comments
	$wp_admin_bar->remove_menu( 'comments' );
}
add_action( 'wp_before_admin_bar_render', 'example_admin_bar_remove_logo_and_comments', 0 );

// ADMIN FOOTER MODIFICATION
function wpse_edit_footer() {
	add_filter( 'admin_footer_text', 'wpse_edit_text', 11, 0 );
}
function wpse_edit_text() {
	return 'Development by Digital impact';
}
add_action( 'admin_init', 'wpse_edit_footer' );

/* -- DISABLE THE EMOJI'S */
function disable_emojis() {
	// Remove actions related to emoji scripts and styles
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	// Remove TinyMCE emoji plugin
	add_filter(
		'tiny_mce_plugins',
		function ( $plugins ) {
			return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
		}
	);
}
add_action( 'init', 'disable_emojis' );

// PATTERNS
// add_theme_support( 'block-patterns' );
// add_action( 'init', function() {
//     $theme_dir = get_template_directory();
//     $theme_folder = basename( $theme_dir ); // This will be 'devkit'
//     $pattern_dir = $theme_dir . '/patterns/';
//     foreach ( glob( $pattern_dir . '*.php' ) as $file ) {
//         register_block_pattern(
//             $theme_folder . '/' . basename( $file, '.php' ),
//             require $file
//         );
//     }
// } );

function apply_wysiwyg_modifications() {
	?>
	<style>
		.acf-editor-wrap[data-toolbar="basic"] iframe {
			min-height: 50px;
		}
		.acf-editor-wrap:not([data-toolbar="basic"]) iframe {
			min-height: 100px;
		}
		.acf-field-wysiwyg {
			min-height: 100px !important;
		}
	</style>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			if (window.acf && acf.add_filter && acf.add_action) {
				acf.add_filter('wysiwyg_tinymce_settings', function(mceInit) {
					mceInit.wp_autoresize_on = true;
					return mceInit;
				});
				acf.add_action('wysiwyg_tinymce_init', function(ed) {
					var wrap = ed.iframeElement ? ed.iframeElement.closest('.acf-editor-wrap') : null;
					if (wrap && wrap.getAttribute('data-toolbar') === 'basic') {
						ed.settings.autoresize_min_height = 50;
					} else {
						ed.settings.autoresize_min_height = 100;
					}
					var iframes = document.querySelectorAll('.acf-editor-wrap iframe');
					iframes.forEach(function(iframe) {
						var parent = iframe.closest('.acf-editor-wrap');
						if (parent && parent.getAttribute('data-toolbar') === 'basic') {
							iframe.style.height = '50px';
						} else {
							iframe.style.height = '110px';
						}
						// Add margin fix for first and last child in iframe body#tinymce
						try {
							var doc = iframe.contentDocument || iframe.contentWindow.document;
							var body = doc && doc.getElementById('tinymce');
							if (body) {
								var children = Array.from(body.children).filter(function(el) {
									return el.nodeType === 1 && el.tagName !== 'STYLE';
								});
								if (children.length > 0) {
									children[0].style.marginTop = '0';
									children[children.length - 1].style.marginBottom = '0';
								}
							}
						} catch (e) {
							// Ignore cross-origin errors
						}
					});
				});
			}
		});
	</script>
	<?php
}

add_action( 'acf/input/admin_footer', 'apply_wysiwyg_modifications' );


// MOVE MENU TO OWN MENU ITEM
function move_menus_to_top_level() {
	// Remove "Menus" from the "Appearance" submenu
	remove_submenu_page( 'themes.php', 'nav-menus.php' );

	// Add a new top-level menu item for "Menus"
	add_menu_page(
		__( 'Menus', 'textdomain' ), // Page title
		__( 'Menus', 'textdomain' ), // Menu title
		'edit_posts',              // Capability
		'nav-menus.php',           // Menu slug
		'',                        // Function (leave empty to use the default)
		'dashicons-menu',          // Icon URL
		15                         // Position
	);
}
add_action( 'admin_menu', 'move_menus_to_top_level' );


// get the the role object
$role_object = get_role( 'editor' );

// add $cap capability to this role object
$role_object->add_cap( 'edit_theme_options' );
$role_object->add_cap( 'gform_full_access' );

/* -- REMOVE TAGS FROM POSTS */
function custom_unregister_tags() {
	unregister_taxonomy_for_object_type( 'post_tag', 'post' );
}
add_action( 'init', 'custom_unregister_tags' );

if ( current_user_can( 'edit_others_posts' ) && ! current_user_can( 'manage_options' ) ) {
	function hide_tools_for_editor() {
		remove_menu_page( 'tools.php' );
	}
	add_action( 'admin_menu', 'hide_tools_for_editor' );
}
// HIDE SUBSCRIBER AND CONTRIBUTOR ROLES
function hide_subscriber_contributor_roles( $roles ) {
	if ( isset( $roles['subscriber'] ) ) {
		unset( $roles['subscriber'] );
	}
	if ( isset( $roles['contributor'] ) ) {
		unset( $roles['contributor'] );
	}
	if ( isset( $roles['author'] ) ) {
		unset( $roles['author'] );
	}
	return $roles;
}
add_filter( 'editable_roles', 'hide_subscriber_contributor_roles' );
/* -- ADD EXCERPTS TO PAGES
add_post_type_support( 'page', 'excerpt' );

/* -- HIDE ADMIN BAR */
// add_filter(‘show_admin_bar’, ‘__return_false’);

/* -- REMOVE ADMIN BUMP */
// add_action('get_header', 'my_filter_head');
// function my_filter_head() {
//  remove_action('wp_head', '_admin_bar_bump_cb');
// }

/* -- DROPDOWN WALKER */
// class CUSTOM_MENU_WALKER extends Walker_Nav_Menu
// {
//  function start_lvl( &$output, $depth = 0, $args = array() ) {
//      $indent = str_repeat("\t", $depth);
//      $output .= "\n$indent<ul class=\"menu\">\n";
//  }
// }


// REMOVE MENU ITEMS FOR USER
function remove_menus() {
	remove_menu_page( 'edit-comments.php' );          //Comments
	// remove_menu_page( 'tools.php' );                  //Tools
	remove_menu_page( 'edit.php' );                  //DEFAULT POST TYPE
}
add_action( 'admin_menu', 'remove_menus' );

// if(current_user_can('client')) {
//  function remove_menus2() {
//      remove_menu_page( 'edit.php?post_type=acf-field-group' );
//      remove_menu_page( 'tools.php' );
//      remove_menu_page( 'themes.php' );
//      remove_menu_page( 'plugins.php' );
//  }
//  add_action( 'admin_menu', 'remove_menus2' );
// }

/* make gravity forms available to Editor role */
// function add_gf_cap()
// {
//     $role = get_role( 'client' );
//     $role->add_cap( 'gform_full_access' );
// }
//  add_action( 'admin_init', 'add_gf_cap' );

// add_filter('posttypes', function($original){
//     global $post;
//     $post_name = $post->post_name;
//     $post_type = $post->post_type;
//     $base_name = 'single-' . $post_type . '-' . $post_name . '.php';
//     $template = locate_template($base_name);
//     if ($template && ! empty($template)) return $template;
//     return $original;
// });

/* RESPONSIVE VIDEO EMBED YOUTUBE AND VIMEO */
// function video_embed($embed){
//     preg_match('/src="(.+?)"/', $embed, $matches);
//     $naked_url = explode( '?', $matches[1]);
//     $url = $naked_url[0];
//     if(str_contains($url, 'youtube')):
//         $video_id_array = explode( '/embed/', $url);
//         $video_id = $video_id_array[1];
//         $image = 'https://i.ytimg.com/vi/' . $video_id . '/hqdefault.jpg';
//         $video = 'https://www.youtube.com/embed/' . $video_id . '?autoplay=1';
//         $lazy_load = true;
//     elseif(str_contains($url, 'vimeo')):
//         $video_id_array = explode( '/video/', $url);
//         $video_id = $video_id_array[1];
//         $image = 'https://vumbnail.com/' . $video_id . '.jpg';
//         $video = 'https://player.vimeo.com/video/' . $video_id . '?autoplay=1';

//         $lazy_load = true;
//     endif;
//     if($lazy_load):
//         $return = '<video-embed>
//             <img loading="lazy" src="' . $image . '">
//             <iframe allow="autoplay" src="" data-src="' . $video . '"></iframe>
//             <button aria-label="Play video"></button>
//         </video-embed>';
//     else:
//         $return = '<div class="responsive-embed widescreen">' . $embed . '</div>';
//     endif;
//     return $return;
// }

/**
 * Get the thumbnail URL for a YouTube or Vimeo video (oEmbed field).
 * @param string $input The video URL or oEmbed HTML (YouTube or Vimeo).
 * @return string|false The thumbnail URL, or false if not found
 */
function get_video_thumbnail_url( $input ) {
	if ( ! $input ) {
		return false;
	}
	$url = $input;
	// If input is an oEmbed HTML, extract the src URL
	if ( preg_match( '/<iframe[^>]+src=["\']([^"\']+)["\']/i', $input, $matches ) ) {
		$url = $matches[1];
	}
	$thumbnail = false;
	// Vimeo
	if ( strpos( $url, 'vimeo.com/' ) !== false ) {
		$path       = wp_parse_url( $url, PHP_URL_PATH );
		$segments   = explode( '/', trim( (string) $path, '/' ) );
		$video_id   = $segments[0];
		$vimeo_hash = $segments[1] ?? null;
		// Try oEmbed for high-res thumbnail
		$oembed_url      = add_query_arg(
			array(
				'url'   => $url,
				'width' => 1280,
			),
			'https://vimeo.com/api/oembed.json'
		);
		$oembed_response = wp_remote_get( $oembed_url );
		if ( ! is_wp_error( $oembed_response ) && 200 === wp_remote_retrieve_response_code( $oembed_response ) ) {
			$oembed_json = wp_remote_retrieve_body( $oembed_response );
			$embed       = json_decode( $oembed_json, true );
			if ( ! empty( $embed['thumbnail_url'] ) ) {
				$thumbnail = $embed['thumbnail_url'];
			}
		}
		// Fallback to Vumbnail if oEmbed failed
		if ( empty( $thumbnail ) ) {
			$thumbnail = $vimeo_hash
				? 'https://vumbnail.com/' . $video_id . '/' . $vimeo_hash . '.jpg'
				: 'https://vumbnail.com/' . $video_id . '.jpg';
		}
	} elseif ( strpos( $url, 'youtube.com/' ) !== false || strpos( $url, 'youtu.be/' ) !== false ) {
		$video_id = null;
		// youtu.be short link
		if ( preg_match( '~youtu\.be/([\w-]{11})~', $url, $matches ) ) {
			$video_id = $matches[1];
		} elseif ( preg_match( '~youtube\.com/embed/([\w-]{11})~', $url, $matches ) ) {
			$video_id = $matches[1];
		} elseif ( preg_match( '~[?&]v=([\w-]{11})~', $url, $matches ) ) {
			$video_id = $matches[1];
		} elseif ( preg_match( '~youtube\.com/v/([\w-]{11})~', $url, $matches ) ) {
			$video_id = $matches[1];
		}
		if ( ! empty( $video_id ) ) {
			$thumbnail = 'https://img.youtube.com/vi/' . $video_id . '/maxresdefault.jpg';
		}
	}
	return ! empty( $thumbnail ) ? $thumbnail : false;
}
// function mytheme_enqueue_block_editor_assets() {
//     wp_enqueue_style(
//         'mytheme-editor-styles',
//         get_template_directory_uri() . '/style-min.css',
//         array(), // Dependencies (optional)
//         '1.0'    // Version (optional)
//     );
// }
// add_action( 'enqueue_block_editor_assets', 'mytheme_enqueue_block_editor_assets' );

function adjust_for_admin_bar() {
	if ( is_admin_bar_showing() ) {
		echo '<style>html { margin-top: 32px !important; header {  top: 32px !important;}</style>';
	}
}
add_action( 'wp_head', 'adjust_for_admin_bar' );

function block_title_sanitized( $block ) {
	return isset( $block['title'] ) ? sanitize_title( $block['title'] ) . '-block' : 'default-block';
}

function block_bg_classes() {
	$background = get_field( 'background' );
	$bgcolor    = ( $background && 'none' !== $background ) ? $background : '';
	if ( ! empty( $bgcolor ) ) {
		return 'section-bg bg-' . esc_attr( $background );
	}
	return '';
}
