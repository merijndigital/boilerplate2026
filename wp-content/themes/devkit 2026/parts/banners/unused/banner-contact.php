
<section class="banner banner-simple mb mt-0">
	<?php $text = get_field( 'text' ); ?>
	<?php $times = get_field( 'openingstijden', 'options' ); ?>
	<?php $starttime = get_field( 'bereikbaarheid_start', 'options' ); ?>
		<?php $endtime = get_field( 'bereikbaarheid_end', 'options' ); ?>
		<?php $emailtext = get_field( 'email_text', 'options' ); ?>
		<?php $phone = get_field( 'phone', 'options' ); ?>
		<?php $email = get_field( 'email', 'options' ); ?>
	<div class="container flex flex-col gap-14">
		<div class="mt-4 flex flex-col items-center justify-center gap-y-4">
		<?php get_template_part( 'parts/partials/title', '', array( 'titleclass' => 'max-w-[75%] max-w-full font-heading text-h2 lg:text-h1 text-center' ) ); ?>
		<?php if ( $text ) : ?>
			<div class="prose max-w-full text-center md:max-w-[75%]">
					<?php echo wp_kses_post( $text ); ?>
			</div>
		<?php endif; ?>
		</div>
		<div class="staggered-from-bottom grid grid-cols-3 gap-4 md:gap-10">
			<div class="col-span-3 flex flex-col gap-3 rounded bg-lightblue p-8 px-6 md:col-span-1 md:p-8">
				<div class="flex grow flex-col gap-3">
					<h2 class="text-h6 lg:text-h5">Bel servicedesk</h2>
					<?php if ( $times ) : ?>
						<?php echo wp_kses_post( $times ); ?>
						<?php echo esc_html( $starttime ); ?> en
						<?php echo esc_html( $endtime ); ?>
					<?php endif; ?>
				</div>
			<div class="grow-0">
					<a href="<?php echo esc_url( 'tel:' . $phone ); ?>" class="button button-blue"><?php echo esc_html( $phone ); ?></a>
			</div>
		</div>
			<div class="col-span-3 flex flex-col gap-3 rounded bg-lightblue p-8 px-6 md:col-span-1 md:p-8">
				<div class="flex grow flex-col gap-3">
					<h2 class="text-h6 lg:text-h5">Stuur een mail</h2>
					<?php if ( $emailtext ) : ?>
						<?php echo wp_kses_post( $emailtext ); ?>
					<?php endif; ?>
				</div>
			<div class="grow-0">
					<a href="<?php echo esc_url( 'mailto:' . sanitize_email( $email ) ); ?>" class="button button-blue"><?php echo esc_html( $email ); ?></a>
			</div>
		</div>
			<?php
				$block_title = get_field( 'block_title' );
				$block_text  = get_field( 'block_text' );
				$link        = get_field( 'block_link' );
			?>

		</div>
	</div>
</section>
