<?php

//Lägg till menyer
add_action("init", "register_my_menus");
function register_my_menus()
{
    register_nav_menus(array(
        "main_menu" => __("Huvudmeny"),
        "footer_menu" => __("Meny sidfot")
    ));
}

//Lägger till och aktivierar custom logo
function themename_custom_logo_setup() {
	$defaults = array(
		'height'               => 158,
		'width'                => 630,
		'flex-height'          => true,
		'flex-width'           => true,
	);
	add_theme_support( 'custom-logo', $defaults );
}
add_action( 'after_setup_theme', 'themename_custom_logo_setup' );

//Aktivera utvald bild
add_theme_support('post-thumbnails');

//Storlekar
add_image_size('square-product-large', 570, 570, array('center', 'center'));
add_image_size('square-product-small', 450, 450, array('center', 'center'));
add_image_size('rectangle-news-large', 1200, 800, array('center', 'center'));
add_image_size('rectangle-news-small', 600, 400, array('center', 'center'));

//Aktivera widget area
add_action('widgets_init', 'alert_widget_init');

function alert_widget_init()
{

    register_sidebar([
        'name'          => 'Varning på startsidan',
        'id'            => 'frontpage-alert-widget',
        'before_widget' => '<div>',
        'after_widget'  => '</div>',
        'before_title'  => '<h2>',
        'after_title'   => '</h2>',
    ]);
}

//Aktivera title-tag
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
});

add_action('init', function () {
    // Webbansvarig: som redaktör, d.v.s. inlägg + sidor
    $redaktor = get_role('editor');
    add_role('webbansvarig', 'Webbansvarig', $redaktor ? $redaktor->capabilities : array('read' => true));
    // Produktansvarig: som skribent, d.v.s. inlägg (produkter och nyheter)
    $skribent = get_role('author');
    add_role('produktansvarig', 'Produktansvarig', $skribent ? $skribent->capabilities : array('read' => true));
});