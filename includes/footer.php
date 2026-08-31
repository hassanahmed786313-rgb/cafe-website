
<!-- Main website footer containing brand information, hours, social links, and contact details. -->
<footer class="site-footer">
        <div class="container">
            <div class="row gy-4 mb-4">
                
                <!-- Café Aurora brand information and social media links. -->
                <div class="col-lg-4">
                    <h5>Café Aurora</h5>
                    <p class="mb-3">Fresh espresso, calm spaces, and genuine hospitality for your everyday rituals. A neighborhood gathering place where coffee, comfort, and connection meet.</p>
                    <div class="social-icons">
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>

                <!-- Café opening hours displayed for each day or group of days. -->
                <div class="col-lg-4">
                    <h5>Hours</h5>
                    <ul class="footer-hours list-unstyled mb-0">
                        <li><span>Mon - Fri</span><span>7:00 AM - 9:00 PM</span></li>
                        <li><span>Saturday</span><span>8:00 AM - 9:00 PM</span></li>
                        <li><span>Sunday</span><span>8:00 AM - 6:00 PM</span></li>
                    </ul>
                </div>

                <!-- Newsletter signup and café contact information. -->
                <div class="col-lg-4">
                    <h5>Stay in touch</h5>
                    <p class="mb-2">Get seasonal menu drops and event invites.</p>
                    <form class="footer-newsletter" onsubmit="return false;">
                        <input type="email" placeholder="Your email address" aria-label="Email address">
                        <button type="submit" class="btn btn-primary-custom btn-sm">Join</button>
                    </form>
                    <p class="mb-0 mt-3"><i class="bi bi-geo-alt-fill"></i> 14 Market Lane, Downtown</p>
                    <p class="mb-0"><i class="bi bi-telephone-fill"></i> +1 (555) 204-9090</p>
                </div>
            </div>

            <!-- Copyright notice with the current year generated automatically by PHP. -->
            <div class="footer-bottom mt-3 pt-4 border-top text-center small">
                © <?= date('Y'); ?> Café Aurora. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Button that allows visitors to quickly return to the top of the page. -->
    <button type="button" id="backToTop" class="back-to-top" aria-label="Back to top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap JavaScript bundle provides interactive Bootstrap components. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Main website JavaScript file. -->
    <script src="<?= url('assets/js/script.js') ?>"></script>
</body>
</html>

