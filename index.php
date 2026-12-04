<?php get_header(); ?>
<div class="top-section">
    <section>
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
<?php get_footer(); ?>