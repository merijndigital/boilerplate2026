<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
<?php
if ( isset( $block['anchor'] ) ) :
	echo esc_attr( $block['anchor'] );
endif;
?>
">
	<div class="container">
		<?php $logos = get_field( 'logos' ); ?>
		<?php $logos = $logos ? $logos : get_field( 'logos', 'options' ); ?>
		<?php $section_title = get_field( 'title' ); ?>
		<?php $section_subtitle = get_field( 'subtitle' ); ?>
		<div class="flex justify-center flex-col items-center">
			<?php
			get_template_part(
				'parts/partials/title',
				'',
				array(
					'title_tag'     => 'h2',
					'title'         => $section_title ? $section_title : '',
					'titleclass'    => ' ',
					'subtitle'      => $section_subtitle ? $section_subtitle : '',
					'subtitleclass' => 'text-lg',
				)
			);
			?>
			<?php
			$buttonalignment = get_field( 'button_alignment' ) ?? 'justify-left';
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

		<?php if ( $logos ) : ?>
			<div class=" flex gap-5 justify-center flex-wrap">
				<?php foreach ( $logos as $logo ) : ?>
					<div class=" w-[200px] h-[100px] flex items-center justify-center">
						<?php
						$link = $logo['link'];
						if ( $link ) :
							$link_url    = $link['url'];
							$link_title  = $link['title'];
							$link_target = $link['target'] ? $link['target'] : '_self';
							?>
							<a class="size-full flex items-center justify-center hover:opacity-50 transition-all" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
						<?php endif; ?>
							<?php $image_id = $logo['logo']; ?>
							<?php if ( $image_id ) : ?>
									<?php echo wp_get_attachment_image( $image_id, 'medium', false, array( 'class' => 'object-contain size-full max-h-8/12 max-w-8/12 ' ) ); ?>
							<?php endif; ?>
						<?php if ( $link ) : ?>
						</a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
