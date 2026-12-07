<?php
/*
Template Name: Undersida tre spalter
Template Post Type: page
*/
?>

<?php get_header(); ?>
<main>
    <div class="div-section">
        <section class="grid-col3">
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