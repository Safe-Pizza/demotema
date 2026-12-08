<?php get_header(); ?>
<!-- Nyhetssidan, kategorisida för news-slug -->
<main>
    <div class="top-section">
        <section>
            <h2>Nyheter</h2>
            <p>Här kan du läsa de senaste nyheterna om Pluppa och våra produkter.</p>
        </section>
    </div>
    <div class="div-section">
        <div class="grid-col2">
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
            ?>
                    <article <?php post_class(); ?>>
                        <?php if (has_post_thumbnail()) {

                            the_post_thumbnail('rectangle-news-small');
                        } ?>
                        <h3><?php the_title(); ?></h3>
                        <span class="date"><?php echo get_the_date(); ?></span>
                        <?php the_excerpt(); ?>
                        <p><a href="<?php the_permalink(); ?>" class="text-link">Läs mer...</a></p>
                    </article>

            <?php
                }
            }
            ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>