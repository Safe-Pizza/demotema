<?php get_header(); ?>
<!-- Fallback för alla sidor om ingen specifik finns -->
<main>
    <div class="top-section">
        <section>
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();

            ?>
                    <h2><?php the_title(); ?></h2>

        </section>
    </div>
    <div class="div-section">
        <section>
            <?php the_content(); ?>
    <?php
                }
            }
    ?>
        </section>
    </div>
</main>
<?php get_footer(); ?>