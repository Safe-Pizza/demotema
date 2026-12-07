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
         <div class="contact-form">
             <form>
                 <div class="form-group">
                     <label for="name">Namn</label>
                     <input type="text" id="name" name="name" required>
                 </div>
                 <div class="form-group">
                     <label for="email">E-post</label>
                     <input type="email" id="email" name="email" required>
                 </div>
                 <div class="form-group">
                     <label for="message">Meddelande</label>
                     <textarea id="message" name="message" rows="5" required></textarea>
                 </div>
                 <button type="submit">Skicka meddelande</button>
             </form>
         </div>
     </div>
 </main>