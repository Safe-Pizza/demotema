<?php

add_action("init", "register_my_menus");

function register_my_menus() 
{
    register_nav_menus(array(
        "main_menu" => __("Huvudmeny"),
        "footer_menu" => __("Meny sidfot")
    ));
}