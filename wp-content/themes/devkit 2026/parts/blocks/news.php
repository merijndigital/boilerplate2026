<?php
$block     = is_array( $block ?? null ) ? $block : array();
$posttype  = 'news';
$selection = get_field( 'selection' );
$title     = get_field( 'title' );
$subtitle  = get_field( 'subtitle' );
$select    = get_field( 'select' );
?>
<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
<?php
if ( isset( $block['anchor'] ) ) :
		echo esc_attr( $block['anchor'] );
endif;
?>
">
	<div class="container">
		<div class="flex justify-between gap-5 flex-wrap">
			<?php
				get_template_part(
					'parts/partials/title',
					'',
					array(
						'title_tag'     => 'h2',
						'title'         => $title ? $title : '',
						'titleclass'    => '',
						'subtitle'      => $subtitle ? $subtitle : '',
						'subtitleclass' => 'text-lg',
					)
				);
				?>
			<?php $buttonalignment = get_field( 'button_alignment' ) ?? 'justify-left'; ?>
			<?php
			get_template_part(
				'parts/partials/buttons',
				'',
				array(
					'class'          => '',
					'containerclass' => $buttonalignment . '',
				)
			);
			?>
		</div>
	</div>
		<?php if ( 'all' === $selection ) : ?>
			<?php
			$args  = array(
				'post_type'      => $posttype,
				'posts_per_page' => -1,
			);
			$query = new WP_Query( $args );
			if ( $query->have_posts() ) :
				?>
			<div class="container grid grid-cols-12 gap-builder">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$id = get_the_ID();
					?>
					<div class="col-span-6">
						<?php get_template_part( 'parts/items/news-item', '', array( 'content' => $id ) ); ?>
					</div>
				<?php endwhile; ?>
			</div>
				<?php
				wp_reset_postdata();
			else :
				?>
					<p>No <?php echo esc_html( $posttype ); ?> found.</p>
			<?php endif; ?>
		<?php elseif ( 'latest' === $selection ) : ?>
		<div class="flex justify-between gap-5 flex-wrap">
			<?php
				get_template_part(
					'parts/partials/title',
					'',
					array(
						'title_tag'     => 'h2',
						'title'         => get_field( 'title' ) ?? 'Latest',
						'titleclass'    => '',
						'subtitle'      => get_field( 'subtitle' ) ?? '',
						'subtitleclass' => 'text-lg',
					)
				);
			?>
			<?php $buttonalignment = get_field( 'button_alignment' ) ?? 'justify-left'; ?>
			<?php
			get_template_part(
				'parts/partials/buttons',
				'',
				array(
					'class'          => '',
					'containerclass' => $buttonalignment . '',
				)
			);
			?>
		</div>
			<?php
			$args  = array(
				'post_type'      => $posttype,
				'posts_per_page' => 3,
			);
			$query = new WP_Query( $args );
			if ( $query->have_posts() ) :
				?>
			<div class="swiper swiper-nieuws overflow-visible! ">
				<div class="swiper-wrapper overflow-visible!">
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						$id = get_the_ID();
						?>
						<div class="swiper-slide h-auto!">
							<?php get_template_part( 'parts/items/news-item', '', array( 'content' => $id ) ); ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
				<?php
				wp_reset_postdata();
			else :
				?>
					<p>No <?php echo esc_html( $posttype ); ?> found.</p>
			<?php endif; ?>
	<?php else : ?>
		<!-- selected -->
		<div class="flex justify-between gap-5 flex-wrap">
			<?php
				get_template_part(
					'parts/partials/title',
					'',
					array(
						'title_tag'     => 'h2',
						'title'         => get_field( 'title' ) ?? 'Latest',
						'titleclass'    => '',
						'subtitle'      => get_field( 'subtitle' ) ?? '',
						'subtitleclass' => 'text-lg',
					)
				);
			?>
			<?php $buttonalignment = get_field( 'button_alignment' ) ?? 'justify-left'; ?>
			<?php
			get_template_part(
				'parts/partials/buttons',
				'',
				array(
					'class'          => '',
					'containerclass' => $buttonalignment . '',
				)
			);
			?>
		</div>
			<?php if ( $select ) : ?>
			<div class="container grid grid-cols-12 gap-5">
				<?php foreach ( $select as $id ) : ?>
					<div class="col-span-6">
						<?php get_template_part( 'parts/items/news-item', '', array( 'content' => $id ) ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif ?>
	<?php endif; ?>
</section>
