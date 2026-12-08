<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= get_template_directory_uri(); ?>/css/styles.css">
    <?php wp_head(); ?>
</head>

<body>
    <div class="wrapper"><!-- Container för hela sidan -->
        <header>
            <div class="logo">
                <a href="<?php echo get_home_url(); ?>">
                    <!-- Om logo finns uppladdad skriv ut (Customizing - Site Identity - Logo) annars text med site title -->
                    <?php
                    $custom_logo_id = get_theme_mod('custom_logo');
                    $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                    if (has_custom_logo()) {
                        echo '<img src="' . esc_url($logo[0]) . '" alt="till startsidan">';
                        echo '<h1 class="site-title hidden">' . get_bloginfo('name') . '</h1>';
                    } else {
                        echo '<h1>' . get_bloginfo('name') . '</h1>';
                    }
                    ?>
                </a>
            </div>
            <!-- Hamburgermeny för mobil navigation -->
            <div id="hamburger-menu" class="display-none">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <!-- Navigation -->
            <div class="top-navigation">
                <nav id="main-menu">
                    <?php wp_nav_menu(["theme_location" => "main_menu"]); ?>
                </nav>
            </div>
        </header>
        <div class="wrapper-content"><!-- Container för sidans innehåll -->