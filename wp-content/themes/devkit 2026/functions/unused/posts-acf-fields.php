<?php
// Register ACF field group for selecting post type in the block editor
add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_local_field_group' ) ) {
			// === CONFIGURATION OPTIONS ===
			// List post types to exclude
			$exclude_post_types = array( 'attachment', 'page', 'post' ); // always exclude 'attachment' and 'page'
			// === END CONFIGURATION ===

			$all_post_types = get_post_types(
				array(
					'public'   => true,
					'_builtin' => false,
				),
				'objects'
			); // Only custom post types
			$choices        = array();
			foreach ( $all_post_types as $slug => $obj ) {
				if ( in_array( $slug, $exclude_post_types, true ) ) {
					continue;
				}
				$choices[ $slug ] = $obj->labels->singular_name;
			}
			acf_add_local_field(
				array(
					'key'           => 'field_block_posts_post_type',
					'label'         => 'Post Type',
					'name'          => 'block_posts_post_type',
					'type'          => 'select',
					'choices'       => $choices,
					'ui'            => 1,
					'return_format' => 'value',
					'parent'        => 'group_block_posts_post_type',

				)
			);
			acf_add_local_field_group(
				array(
					'key'      => 'group_block_posts_post_type',
					'title'    => 'Block: Posts - Post Type',
					'fields'   => array(), // leave empty so it doesn't duplicate
					'location' => array(
						array(
							array(
								'param'    => 'block',
								'operator' => '==',
								'value'    => 'acf/posts',
							),
						),
					),
				)
			);

			// Get the group key for the UI-created field group for acf/posts
			$groups = acf_get_field_groups( array( 'block' => 'acf/posts' ) );
			if ( $groups && isset( $groups[0]['key'] ) ) {
				$group_key = $groups[0]['key'];
				// Remove any existing select field and tab field with the same keys
				acf_remove_local_field( 'field_block_posts_post_type' );
				acf_remove_local_field( 'field_block_posts_post_type_tab' );
				// Add the select field in its own tab (ACF UI: 'Tab' field type)
				$tab_field    = array(
					'key'       => 'field_block_posts_post_type_tab',
					'label'     => 'Post Type',
					'type'      => 'tab',
					'placement' => 'top',
					'parent'    => $group_key,
				);
				$select_field = array(
					'key'           => 'field_block_posts_post_type',
					'label'         => 'Post Type',
					'name'          => 'block_posts_post_type',
					'type'          => 'select',
					'choices'       => $choices,
					'ui'            => 1,
					'return_format' => 'value',
					'parent'        => $group_key,
				);
				acf_add_local_field( $tab_field );
				acf_add_local_field( $select_field );
			}
		}
	}
);
