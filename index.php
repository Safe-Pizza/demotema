<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= get_template_directory_uri(); ?>/css/styles.css">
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
                <div class="top-section">
                    <section>
                        <h2>Nyheter</h2>
                        <p>Här kan du läsa de senaste nyheterna om Pluppa och våra produkter.</p>
                    </section>
                </div>
                <div class="div-section">
                    <section>
                        <?php
                        if (have_posts()) {
                            while (have_posts()) {
                                the_post();

                        ?>
                                <article>
                                    <h3><?php the_title(); ?></h3>
                                    <?php the_excerpt(); ?>
                                    <p><a href="<?php the_permalink(); ?>">Till nyheten</a></p>
                                </article>
                        <?php
                            }
                        }
                        ?>
                    </section>
                </div>
            </main>
        </div>
        <footer>
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="./images/logo/pluppa-logo-vit.svg" alt="" width="200" height="50">
                    <p>&copy; 2026 Pluppa AB. Fiktivt företag för stressrelief.</p>
                </div>
                <div class="footer-navigation">
                    <nav id="footer-menu">
                        <ul>
                            <li><a href="index.html">Startsida</a></li>
                            <li><a href="news.html">Nyheter</a></li>
                            <li><a href="about.html">Om oss</a></li>
                            <li><a href="contact.html">Kontakt</a></li>
                            <li><a href="ai.html">AI</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </footer>
    </div>
    <script type="module" src="./js/main.js"></script>
</body>

</html>