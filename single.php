<?php get_header(); ?>
<!-- Mall för single post -->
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
                                <?php the_post_thumbnail('rectangle-news-large'); ?>
                            </div>
                            <?php the_content(); ?>
                            <?php
                            $link = get_category_by_slug("news");
                            ?>
                            <p><a href="<?php echo get_category_link($link->term_id) ?>" class="text-link"><- Tillbaka till Nyheter</a></p>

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