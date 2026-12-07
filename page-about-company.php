<?php get_header(); ?>
<main>
    <div class="top-section">
        <section>
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();

            ?>
                    <h2><?php the_title(); ?></h2>
                    <?php the_content(); ?>
        </section>
<?php
                }
            }
?>
    </div>
    <div class="div-section">
        <section class="grid-col2">
            <h3>Personalen</h3>
            <?php
            $personal = new WP_Query([
                'post_type'      => 'post',
                'category_name'  => 'personal',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ]);

            if ($personal->have_posts()) {
                while ($personal->have_posts()) {
                    $personal->the_post();
            ?>

                    <article class="category-personal">
                        <h4><?php the_title(); ?></h4>
                        <span><?php echo get_post_meta(get_the_ID(), "personal-title", true) ?></span>
                        <?php the_content(); ?>
                    </article>
            <?php
                }
            }
            ?>
        </section>
    </div>
</main>
<?php get_footer(); ?>