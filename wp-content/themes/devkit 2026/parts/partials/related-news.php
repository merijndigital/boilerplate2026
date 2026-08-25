<?php
$args              = is_array( $args ?? null ) ? $args : array();
$related_count_raw = $args['related_count'] ?? null;
$related_count     = is_int( $related_count_raw ) && $related_count_raw > 0 ? $related_count_raw : 2;
$current_id        = get_the_ID();
$related_post_type = get_post_type();
$related_taxonomy  = is_string( $args['taxonomy'] ?? null ) ? $args['taxonomy'] : '';
$final_ids         = array();

// 1. Check for ACF relationship field 'related'.
$acf_related = get_field( 'related' );
if ( ! empty( $acf_related ) && is_array( $acf_related ) ) {
	foreach ( $acf_related as $related_id ) {
		if ( $related_id !== $current_id && count( $final_ids ) < $related_count ) {
			$final_ids[] = $related_id;
		}
	}
}

// 2. Fill with related by taxonomy if needed.
$remaining = $related_count - count( $final_ids );
if ( ! empty( $related_taxonomy ) && $remaining > 0 ) {
	$tax_terms = wp_get_post_terms( $current_id, $related_taxonomy, array( 'fields' => 'ids' ) );
	if ( ! empty( $tax_terms ) ) {
		$related_query = new WP_Query(
			array(
				'post_type'      => $related_post_type,
				'posts_per_page' => $remaining,
				'post__not_in'   => array_merge( array( $current_id ), $final_ids ),
				'tax_query'      => array(
					array(
						'taxonomy' => $related_taxonomy,
						'field'    => 'term_id',
						'terms'    => $tax_terms,
					),
				),
			)
		);
		while ( $related_query->have_posts() ) {
			$related_query->the_post();
			$related_id = get_the_ID();
			if ( ! in_array( $related_id, $final_ids, true ) ) {
				$final_ids[] = $related_id;
			}
			if ( count( $final_ids ) >= $related_count ) {
				break;
			}
		}
		wp_reset_postdata();
	}
}

// 3. Fill with random others if still not enough.
$remaining = $related_count - count( $final_ids );
if ( $remaining > 0 ) {
	$fallback_query = new WP_Query(
		array(
			'post_type'      => $related_post_type,
			'posts_per_page' => $remaining,
			'post__not_in'   => array_merge( array( $current_id ), $final_ids ),
			'orderby'        => 'rand',
		)
	);
	while ( $fallback_query->have_posts() ) {
		$fallback_query->the_post();
		$related_id = get_the_ID();
		if ( ! in_array( $related_id, $final_ids, true ) ) {
			$final_ids[] = $related_id;
		}
		if ( count( $final_ids ) >= $related_count ) {
			break;
		}
	}
	wp_reset_postdata();
}
?>
		<section>
			<div class="container grid grid-cols-12 gap-5">
				<div class="col-span-12">
					<h2 class="">Related <?php echo esc_html( get_post_type() ); ?></h2>
				</div>
				<?php
				if ( ! empty( $final_ids ) ) :
					foreach ( $final_ids as $related_id ) :
						?>
						<div class="col-span-12 md:col-span-6">
							<?php get_template_part( 'parts/items/news-item', '', array( 'content' => $related_id ) ); ?>
						</div>
						<?php
					endforeach;
			else :
				?>
				<div class="col-span-12">
					<p>No related <?php echo esc_html( get_post_type() ); ?> found.</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
