 <?php get_header(); ?>
 <!-- Kontaktsidan -->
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
    <!-- Kontaktformulär, Plugin Contact Form 7 -->
 <div class="div-section">
     <div>
         <?php echo do_shortcode('[contact-form-7 id="cc183e9" title="Contact message form"]'); ?>
     </div>
 </div>
 </main>
 <?php get_footer(); ?>