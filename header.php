<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= get_template_directory_uri(); ?>/css/styles.css">
    <?php wp_head(); ?>
    <title>Nyheter | Pluppa</title>
</head>

<body>
    <div class="wrapper">
        <header>
            <div class="logo">
                <a href="index.html">
                    <img src="./images/logo/pluppa-logo.svg" alt="" width="200" height="100">
                </a>
                <h1 class="site-title hidden">Pluppa</h1>
            </div>
            <div id="hamburger-menu" class="display-none">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <div class="top-navigation">
                <nav id="main-menu">
                    <ul>
                        <li><a href="index.html">Startsida</a></li>
                        <li><a href="products.html">Produkter</a></li>
                        <li><a href="news.html" class="active-link">Nyheter</a></li>
                        <li><a href="about.html">Om oss</a></li>
                        <li><a href="contact.html">Kontakt</a></li>
                    </ul>
                </nav>
            </div>
        </header>
        <div class="wrapper-content">
            <main>