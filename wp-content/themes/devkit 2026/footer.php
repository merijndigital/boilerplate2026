
<footer class="bg-primary/50 ">
	<div id="footer-main" class="py-10">
		<div class="container">
			<div class="grid grid-cols-12 gap-builder">
				<div class="col-span-12 lg:col-span-4">
					<?php
						$menu_name = 'footer_nav';
					$locations     = get_nav_menu_locations();
					if ( $locations ) {

						if ( isset( $locations[ $menu_name ] ) ) {
							$footer_menu = wp_get_nav_menu_object( $locations[ $menu_name ] );
							echo '<h5 class="text-h6 lg:text-h5 mb-3">' . esc_html( $footer_menu->name ) . '</h5>';
						}
					}
					?>
					<nav class="menu">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer_nav',
								'menu_class'     => ' text-base',
								'container'      => '', // Don't wrap in a div
							)
						);
						?>
					</nav>
				</div>

					<div class="col-span-12 lg:col-span-4">
						<?php $phone = get_field( 'phone', 'options' ); ?>
						<?php if ( $phone ) : ?>
							<a class="" href="<?php echo esc_url( 'tel:' . $phone ); ?>"><?php echo esc_html( $phone ); ?></a>
						<?php endif; ?>
						<?php $email = get_field( 'email', 'options' ); ?>
						<?php if ( $email ) : ?>
							<a class="" href="<?php echo esc_url( 'mailto:' . sanitize_email( $email ) ); ?>"><?php echo esc_html( $email ); ?></a>
						<?php endif; ?>
				<div class="prose">
					<?php echo wp_kses_post( get_field( 'address', 'options' ) ); ?>
					</div>
				</div>

				<div class="col-span-12 lg:col-span-4">

					<?php $socials = get_field( 'socials', 'options' ); ?>
					<?php if ( have_rows( 'socials', 'options' ) ) : ?>
						<?php
						while ( have_rows( 'socials', 'options' ) ) :
							the_row();
							?>
							<?php $social_link = get_sub_field( 'social_link' ); ?>
								<?php
								if ( $social_link ) :
									$link_url    = $social_link['url'];
									$link_title  = $social_link['title'];
									$link_target = $social_link['target'] ? $social_link['target'] : '_self';
									$link_target = in_array( $link_target, array( '_blank', '_self', '_parent', '_top' ), true ) ? $link_target : '_self';
									?>
									<?php $icon = get_sub_field( 'icon' ); ?>
									<a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
										<?php if ( $icon ) : ?>
											<?php echo wp_kses_post( $icon ); ?>
										<?php else : ?>
											<?php echo esc_html( $link_title ); ?>
										<?php endif; ?>
									</a>
								<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>

				</div>

			</div>
		</div>
	</div>
	<div id="footer-lower" class="bg-primary/20">
		<div class="container container-full flex gap-5 justify-between flex-wrap">
			<nav class=" menu grow-1 md:grow-0">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer_lower_nav',
								'menu_class'     => 'flex gap-4', // Add your desired classes for styling
								'container'      => '', // Don't wrap in a div
								'fallback_cb'    => false, // Don't show a fallback menu if not set
							)
						);
						?>
			</nav>
				<?php $company_name = get_field( 'company_name', 'options' ); ?>
				<?php if ( $company_name ) : ?>
					<div class="flex gap-5 w-max justify-center grow-1 md:grow-0">
						<p class="text-sm">Copyright <?php echo esc_html( $company_name ); ?> <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
					</div>
					<?php endif; ?>
		</div>
	</div>
</footer>



<?php wp_footer(); ?>


</body>
</html>


<!--
						.-.
						|_:_|
					/(_Y_)\
.                   ( \/M\/ )
'.               _.'-/'-'\-'._
	':           _/.--'[[[[]'--.\_
	':        /_'  : |::"| :  '.\
		':     //   ./ |oUU| \.'  :\
		':  _:'..' \_|___|_/ :   :|
			':.  .'  |_[___]_|  :.':\
			[::\ |  :  | |  :   ; : \
			'-'   \/'.| |.' \  .;.' |
			|\_    \  '-'   :       |
			|  \    \ .:    :   |   |
			|   \    | '.   :    \  |
			/       \   :. .;       |
			/     |   |  :__/     :  \\
			|  |   |    \:   | \   |   ||
			/    \  : :  |:   /  |__|   /|
			|     : : :_/_|  /'._\  '--|_\
			/___.-/_|-'   \  \
						'-'
	"I find your lack of faith disturbing."
-->
