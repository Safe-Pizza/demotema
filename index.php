<?php get_header(); ?>
<div class="top-section">
    <section>
        <h2>Nyheter</h2>
        <p>Här kan du läsa de senaste nyheterna om Pluppa och våra produkter.</p>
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