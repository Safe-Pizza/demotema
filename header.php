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
                    <img src="<?= get_template_directory_uri(); ?>/images/logo/pluppa-logo.svg" alt="till startsidan" width="200" height="100">
                </a>
                <h1 class="site-title hidden">Pluppa</h1>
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