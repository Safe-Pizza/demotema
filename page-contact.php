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
    <div class="div-section">
        <section>
            <?php echo do_shortcode('[contact-form-7 id="47b62b6" title="Contact message form"]'); ?>
        </section>
    </div>
 </main>
 <?php get_footer(); ?>