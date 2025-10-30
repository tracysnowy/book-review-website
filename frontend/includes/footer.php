    <!-- Footer -->
    <footer class="footer-custom mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">
                        <i class="fas fa-book me-2"></i>BookVibe
                    </h5>
                    <p class="footer-text">
                        Discover your next great read with our comprehensive book review platform. 
                        Join thousands of readers sharing their literary experiences.
                    </p>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="footer-subtitle">Browse</h6>
                    <ul class="footer-links">
                        <li><a href="browse.php">All Books</a></li>
                        <li><a href="browse.php?genre=fiction">Fiction</a></li>
                        <li><a href="browse.php?genre=romance">Romance</a></li>
                        <li><a href="browse.php?genre=thriller">Thriller</a></li>
                        <li><a href="browse.php?genre=fantasy">Fantasy</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="footer-subtitle">Account</h6>
                    <ul class="footer-links">
                        <?php if ($isLoggedIn): ?>
                            <li><a href="account.php">My Profile</a></li>
                            <li><a href="favorites.php">My Favorites</a></li>
                            <li><a href="reviews.php">My Reviews</a></li>
                        <?php else: ?>
                            <li><a href="../backend/login.php">Login</a></li>
                            <li><a href="../backend/register.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="footer-subtitle">Support</h6>
                    <ul class="footer-links">
                        <li><a href="#help">Help Center</a></li>
                        <li><a href="#contact">Contact Us</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#privacy">Privacy</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="footer-subtitle">Connect</h6>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-goodreads"></i></a>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="footer-copyright">
                        &copy; 2024 BookVibe. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="footer-tech">
                        <small class="text-muted">
                            <i class="fas fa-code me-1"></i>Built with PHP & Bootstrap
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>
</body>
</html>