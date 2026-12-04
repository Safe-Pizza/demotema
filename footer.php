        </div>
        <footer>
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="<?= get_template_directory_uri(); ?>/images/logo/pluppa-logo-vit.svg" alt="" width="200" height="50">
                    <p>&copy; 2026 Pluppa AB. Fiktivt företag för stressrelief.</p>
                </div>
                <div class="footer-navigation">
                    <nav id="footer-menu">
                        <?php wp_nav_menu(["theme_location" => "footer-menu"]); ?>
                    </nav>
                </div>
            </div>
        </footer>
        </div>
        <script type="module" src="<?= get_template_directory_uri(); ?>/js/main.js"></script>
        <?php wp_footer(); ?>
        </body>

        </html>