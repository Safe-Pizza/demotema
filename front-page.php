<?php get_header(); ?>
<!-- Startsida -->
<main>
    <!-- Widget område -->
    <?php if (is_active_sidebar('frontpage-alert-widget')) : ?>

        <div class="div-section">
            <div class="alert-widget">
                <?php dynamic_sidebar('frontpage-alert-widget'); ?>
            </div>
        </div>

    <?php endif; ?>
    <div class="top-section">
        <section>
            <h2>Bygg din alldeles egna klicker</h2>
            <p>Pluppa gör 3D-printade fidget-klickers i tangentbordsformat. Du väljer antal tangenter,
                färger och vad som står på varje tangent. Vi printar och skickar.</p>
        </section>

    </div>
    <div class="div-section">
        <section class="grid-col2">
            <?php
            query_posts('category_name=info-block-1-startsida&posts_per_page=1'); //Filtrerad loop för startsidan
            if (have_posts()) {
                while (have_posts()) {
                    the_post();

                    //Kontroll bild
                    if (has_post_thumbnail()) {
            ?>
                        <div class="image-container">
                            <?php the_post_thumbnail('square-product-large'); ?>
                        </div>
                        <div>
                            <h3><?php the_title(); ?></h3>
                            <?php the_content(); ?>
                        </div>

            <?php
                    }
                }
            }
            ?>

        </section>
    </div>
    <div class="div-section">
        <section class="grid-col2">
            <?php
            query_posts('category_name=info-block-2-startsida&posts_per_page=1'); //Filtrerad loop för startsidan
            if (have_posts()) {
                while (have_posts()) {
                    the_post();

                    //Kontroll bild
                    if (has_post_thumbnail()) {
            ?>
                        <div>
                            <h3><?php the_title(); ?></h3>
                            <?php the_content(); ?>
                        </div>
                        <div class="image-container">
                            <?php the_post_thumbnail('square-product-large'); ?>
                        </div>

            <?php
                    }
                }
            }
            ?>

        </section>
    </div>
</main>
<?php get_footer(); ?>