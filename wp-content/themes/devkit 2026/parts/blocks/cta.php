<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<section class="<?php echo block_title_sanitized( $block ); ?> <?php echo block_bg_classes(); ?>" id="
<?php
if ( isset( $block['anchor'] ) ) :
	echo $block['anchor'];
endif;
?>
	">
		<div class="container">
			<?php $image = get_field( 'image' ); ?>
			<?php $section_title = get_field( 'title' ); ?>
			<?php $subtitle = get_field( 'subtitle' ); ?>
			<?php $text = get_field( 'text' ); ?>

				<div class="bg-primary/50 grid h-full min-h-[300px] grid-cols-12  md:min-h-[350px]">
					<?php if ( $image ) : ?>
						<?php $image_url = wp_get_attachment_image_url( $image, 'mediumlarge' ); ?>
						<img class="md:oder-last bg-red col-span-12 aspect-video w-full object-cover md:aspect-[none] md:h-full lg:col-span-6" src="<?php echo $image_url; ?>" alt="">
					<?php endif; ?>
					<div class="col-span-12 flex h-full flex-col justify-between gap-builder p-custom md:order-first lg:col-span-6">
						<div class="grow-1">

					<?php
					$titleclass    = ' ';
					$subtitleclass = 'text-lg';
					get_template_part(
						'parts/partials/title',
						'',
						array(
							'title_tag'     => 'h2',
							'title'         => $section_title ? $section_title : '',
							'titleclass'    => $titleclass,
							'subtitle'      => $subtitle ? $subtitle : '',
							'subtitleclass' => $subtitleclass,
						)
					);
					?>
						<?php if ( $text ) : ?>
							<?php echo $text; ?>
						<?php endif; ?>
					</div>
					<?php
					get_template_part(
						'parts/partials/buttons',
						'',
						array(
							'class'          => '',
							'containerclass' => 'justify-left grow-0',
						)
					);
					?>
				</div>
			</div>

	</div>
</section>
