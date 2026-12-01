<footer>
    <div class="wrap">
        <div class="footer-top">
            <p class="footer-brand">recovery<br>business<br>hub<span class="footer-brand__dot">.</span></p>
            <ul class="footer-links">
                <li><a href="/jobs">Jobs</a></li>
                <li><a href="/businesses">Businesses</a></li>
                <li><a href="/post-job">Post a job</a></li>
                <li><a href="/add-business">List your business</a></li>
                <li><a href="/manage-listing">Manage your listing</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/privacy">Privacy</a></li>
                <li><a href="mailto:recoverybusinesshub@gmail.com">recoverybusinesshub@gmail.com</a></li>
            </ul>
        </div>
        <ul class="footer-links footer-social" aria-label="Recovery Business Hub on social media">
            <li><a href="https://www.facebook.com/profile.php?id=61575303073968" target="_blank" rel="noopener">Facebook</a></li>
            <li><a href="https://www.instagram.com/recoverybusinesshub/" target="_blank" rel="noopener">Instagram</a></li>
            <li><a href="https://www.youtube.com/channel/UC9QdgPlsyMsmk37yRq_V98w" target="_blank" rel="noopener">YouTube</a></li>
        </ul>
        <hr class="footer-rule">
        <p class="footer-help">Need help right now? Call or text 988.</p>
        <p class="footer-credit">&copy; <?php echo date('Y'); ?> Recovery Business Hub. Built by <a href="https://techdadmedia.com/" data-build="rbh-footer-tdm-2026-11-29">Tech Dad Media</a>.</p>
    </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Back to top">&uarr;</button>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
</script>

</body>

</html>
