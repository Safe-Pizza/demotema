<?php get_header(); ?>
<main>
    <div class="div-section">
        <section class="grid-col1">
            <article>
                <?php
                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                ?>
                        <span class="date"><?php the_date(); ?></span>
                        <h2><?php the_title(); ?></h2>
                        <?php
                        //Kontroll bild
                        if (has_post_thumbnail()) {
                        ?>
                            <div class="image-container">
                                <?php the_post_thumbnail('square-product-large'); ?>
                                <?php the_content(); ?>
                            </div>
                        <?php
                        }
                        ?>
                <?php
                    }
                }
                ?>
            </article>
        </section>
    </div>
</main>
<?php get_footer(); ?>