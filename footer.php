</div>
<footer>
    <div class="footer-content">
        <div class="footer-logo">
            <img src="<?= get_template_directory_uri(); ?>/images/logo/pluppa-logo-vit.svg" alt="" width="200" height="50">
            <p>&copy; 2026 Pluppa AB. Fiktivt företag för stressrelief.</p>
        </div>
        <!-- Footer navigation -->
        <div class="footer-navigation">
            <nav id="footer-menu">
                <?php wp_nav_menu(["theme_location" => "footer_menu"]); ?>
            </nav>
        </div>
    </div><!-- Slut container sidinnehåll -->
</footer>
</div><!-- Slut container hela sidan -->
<script type="module" src="<?= get_template_directory_uri(); ?>/js/main.js"></script>
<?php wp_footer(); ?>
</body>

</html>