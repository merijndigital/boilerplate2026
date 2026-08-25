<div id="mobile-menu" class="block lg:hidden invisible lg:visible transition-all  duration-300 ">
	<span class="bg-black inset-0 absolute opacity-0 size-full -z-10 transition-all duration-500 overlay"></span>
	<div class="mobile-menu-container container container-full py-5 bg-white transition-all duration-300">
		<nav class="menu mobile-menu">
		<?php
				wp_nav_menu(
					array(
						'theme_location' => 'mobile_nav',
						'menu_class'     => 'flex flex-col gap-4', // Add your desired classes for styling
						'container'      => '', // Don't wrap in a div
						'fallback_cb'    => false, // Don't show a fallback menu if not set
					)
				);
				?>
		</nav>
	</div>
</div>
