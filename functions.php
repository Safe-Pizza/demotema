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

//Aktivera utvald bild
add_theme_support('post-thumbnails');

//Storlekar
add_image_size('square-product-large', 570, 570, array('center', 'center'));
add_image_size('square-product-small', 250 , 250, array('center', 'center'));