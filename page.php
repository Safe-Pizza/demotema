<?php get_header(); ?>
<!-- Mall för page -->
<main>
    <div class="div-section">
        <section>
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();

            ?>
                    <h2><?php the_title(); ?></h2>
                    <?php the_content(); ?>
            <?php
                }
            }
            ?>
        </section>
    </div>
</main>
<?php get_footer(); ?>