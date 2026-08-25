<?php $block = is_array( $block ?? null ) ? $block : array(); ?>
WIP contact field from options
<?php $block_title = is_string( $block['title'] ?? null ) ? $block['title'] : 'contact'; ?>
<section class=" fade-from-bottom <?php echo sanitize_title( $block_title ); ?>-block" id="
<?php
if ( isset( $block['anchor'] ) ) :
	echo $block['anchor'];
endif;
?>
	">
		<div class="container">
			<div class="grid grid-cols-2 gap-4 lg:gap-10">
				<div class="order-first col-span-2 lg:order-last lg:col-span-1">
					<div class="flex flex-col gap-6 rounded px-6 py-8 shadow-custom md:p-10">
						<?php $form_title = get_field( 'form_title' ); ?>
						<?php if ( $form_title ) : ?>
						<h3 class="text-h4"><?php echo $form_title; ?></h3>
					<?php endif; ?>
					[gravityform id="1" title="false" description="true" ajax="true"]
				</div>
			</div>
			<div class="order-last col-span-2 flex flex-col gap-10 lg:order-first lg:col-span-1">

				<?php
				get_template_part(
					'parts/includes/title',
					'',
					array(
						'title_class'    => 'text-h2',
						'subtitle_class' => 'text-base',
					)
				);
				?>

				<?php if ( get_field( 'text' ) ) : ?>
					<div class="prose mt-10">
						<?php echo get_field( 'text' ); ?>
					</div>
				<?php endif; ?>

				<div class="mt-16 grid grid-cols-2 gap-4">
						<div class="col-span-1">
							<h5 class="mb-4 text-h6 lg:text-h5">Adres</h5>
							<?php $company_name = get_field( 'company_name', 'options' ); ?>
							<?php if ( $company_name ) : ?>
								<h6 class="mb-1 lg:text-base"><?php echo $company_name; ?></h6>
							<?php endif; ?>
							<?php $address = get_field( 'address', 'options' ); ?>
							<?php if ( $address ) : ?>
							<div class="prose">
								<?php echo $address; ?>
							</div>
						<?php endif; ?>
					</div>
					<div class="col-span-1 flex flex-col gap-3">
							<div>
								<h5 class="mb-4 text-h6 lg:text-h5">Contact</h5>
								<?php $phone = get_field( 'phone', 'options' ); ?>
								<?php if ( $phone ) : ?>
									<a class="block text-blue underline transition hover:text-darkblue" href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a>
								<?php endif; ?>

								<?php $email = get_field( 'email', 'options' ); ?>
								<?php if ( $email ) : ?>
									<a class="block text-blue underline transition hover:text-darkblue" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
								<?php endif; ?>
							</div>
							<?php $openinstijden = get_field( 'Openingstijden', 'options' ); ?>
							<?php if ( $openinstijden ) : ?>
							<div class="prose">
								<?php echo $openinstijden; ?>
								<?php $starttime = get_field( 'bereikbaarheid_start', 'options' ); ?>
								<?php $endtime = get_field( 'bereikbaarheid_end', 'options' ); ?>
								<?php echo $starttime; ?> en
								<?php echo $endtime; ?>
							</div>
							<?php endif; ?>
					</div>
				</div>

				<?php
				$image = get_field( 'image' );
				$size  = 'large';
				if ( $image ) :
					$imageurl = wp_get_attachment_image_url( $image, $size, '', array( 'class' => '' ) );
					?>
					<img class="rounded-lg" src="<?php echo $imageurl; ?>" alt="<?php echo get_the_title( $image ); ?>">

				<?php endif; ?>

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
		</div>
	</div>
</section>
