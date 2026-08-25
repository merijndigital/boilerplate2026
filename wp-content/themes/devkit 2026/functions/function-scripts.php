<?php

function my_load_scripts() {

	// wp_dequeue_style( 'wp-block-library' );
	// wp_dequeue_style( 'wp-block-library-theme' );
	// wp_dequeue_style( 'global-styles' );
	// wp_dequeue_style( 'classic-theme-styles' );

	wp_enqueue_style( 'fontawesome-6', get_template_directory_uri() . '/assets/fonts/fontawesome/css/all.min.css', array(), '6.7.2' );

	wp_enqueue_script( 'swiper-js', get_template_directory_uri() . '/node_modules/swiper/swiper-bundle.min.js', array(), '12.1.0', true );
	wp_enqueue_style( 'swiper-css', get_template_directory_uri() . '/node_modules/swiper/swiper-bundle.min.css', array(), '12.1.0' );

	// wp_enqueue_script( 'fancybox-js', get_template_directory_uri() . '/node_modules/@fancyapps/ui/dist/fancybox/fancybox.umd.js', [], '', true );
	// wp_enqueue_style( 'fancybox-css', get_template_directory_uri() . '/node_modules/@fancyapps/ui/dist/fancybox/fancybox.css', [], '' );
	// wp_enqueue_script( 'fancybox-js', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js', [], '5.0.26', true );
	// wp_enqueue_style( 'fancybox-css', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css', [], '5.0.26' );

	// Load ScrollToPlugin (make it dependent on GSAP)
	wp_enqueue_script( 'gsap-js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
	wp_enqueue_script( 'gsap-scrollto', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollToPlugin.min.js', array( 'gsap-js' ), '3.12.5', true );
	wp_enqueue_script( 'gsap-st', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/ScrollTrigger.min.js', array( 'gsap-js' ), '3.11.3', true );

	wp_enqueue_style( 'app-css', get_template_directory_uri() . '/style.css', array(), (string) filemtime( get_template_directory() . '/style.css' ) );
	wp_enqueue_script( 'app', get_template_directory_uri() . '/assets/js/app-min.js', array(), (string) filemtime( get_template_directory() . '/assets/js/app-min.js' ), true );
}

add_action( 'wp_enqueue_scripts', 'my_load_scripts' );
