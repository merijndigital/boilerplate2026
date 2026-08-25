<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
<section class="<?php echo esc_attr( block_title_sanitized( $block ) . ' ' . block_bg_classes() ); ?>" id="
<?php
if ( isset( $block['anchor'] ) ) :
	echo esc_attr( $block['anchor'] );
endif;
?>
">
	<div class="container">
		<div class="flex flex-wrap-justify-between gap-5">
			<?php
				$title         = get_field( 'title' ) ?? '';
				$titleclass    = 'max-w-full lg:max-w-[75%] ';
				$subtitle      = get_field( 'subtitle' ) ?? '';
				$subtitleclass = 'text-lg';
				get_template_part(
					'parts/partials/title',
					'',
					array(
						'title_tag'     => 'h2',
						'title'         => $title,
						'titleclass'    => $titleclass,
						'subtitle'      => $subtitle,
						'subtitleclass' => $subtitleclass,
					)
				);
				?>

			<?php
			get_template_part(
				'parts/includes/buttons',
				'',
				array(
					'class'          => '',
					'containerclass' => 'justify-left',
				)
			);
			?>
		</div>

		<div class="grid grid-cols-12 gap-builder">
			<?php if ( get_field( 'text' ) ) : ?>
				<div class="col-span-12 lg:col-span-6">
					<?php the_field( 'text' ); ?>
				</div>
				<div class="col-span-12 lg:col-span-6 border">

					<?php gravity_form( '1', false, false, false, null, true ); ?>
				</div>
			<?php endif; ?>

			<div class="col-span-12 lg:col-span-6">
				<?php
				if ( get_field( 'form' ) ) :
					gravity_form( (string) get_field( 'form' ), false, false, false, null, true );
endif;
				?>
				WIP
			</div>
		</div>
	</div>
</section>
