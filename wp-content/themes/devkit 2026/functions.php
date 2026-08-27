<?php
require_once get_template_directory() . '/functions/function-scripts.php';
require_once get_template_directory() . '/functions/function-acf.php';
require_once get_template_directory() . '/functions/function-custom.php';
require_once get_template_directory() . '/functions/function-post-types.php';

// add_filter('gform_disable_form_theme_css', '__return_true');
// add_filter('gform_disable_form_css', '__return_true');
// function dequeue_gravity_forms_stylesheets() {
//     wp_dequeue_style('gforms_reset_css'); // Resets CSS
//     wp_dequeue_style('gforms_datepicker_css'); // Datepicker CSS
//     wp_dequeue_style('gforms_formsmain_css'); // Forms main CSS
//     wp_dequeue_style('gforms_ready_class_css'); // Ready classes CSS
//     wp_dequeue_style('gforms_browsers_css'); // Browser-specific CSS
// }
// add_action('wp_print_styles', 'dequeue_gravity_forms_stylesheets', 100);
