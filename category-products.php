<?php get_header(); ?>
<!-- Produktsidan, kategorisida för products-slug -->
<main>
    <div class="top-section">
        <section>
            <h2>Produkter</h2>
            <p>Här kan du läsa om våra produkter och hitta den perfekta klickern för dig.</p>
        </section>
    </div>
    <div class="div-section">
        <div class="grid-col3">
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
            ?>
                    <article <?php post_class(); ?>>
                        <?php if (has_post_thumbnail()) {

                            the_post_thumbnail('square-product-small');
                        } ?>
                        <h3><?php the_title(); ?></h3>
                        <span class="price"><?php echo get_post_meta(get_the_ID(), "price", true) ?>:-</span>
                        <?php the_content(); ?>
                    </article>

            <?php
                }
            }
            ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>