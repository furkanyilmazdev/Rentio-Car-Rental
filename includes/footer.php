<footer class="bg-dark" id="tempaltemo_footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 pt-5">
                <h2 class="h2 border-bottom pb-3 border-light logo footer-logo"><i class="fas fa-gem me-2" style="color:#C9A55C"></i>AUREVIA</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li><i class="fas fa-map-marker-alt fa-fw"></i> Istanbul, TR</li>
                    <li><i class="fa fa-phone fa-fw"></i> +90 212 123 45 67</li>
                    <li><i class="fa fa-envelope fa-fw"></i> info@aurevia.com</li>
                </ul>
            </div>
            
            <div class="col-md-4 pt-5">
                <h2 class="h2 text-light border-bottom pb-3 border-light">Hızlı Erişim</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li><a class="text-decoration-none" href="index.php">Anasayfa</a></li>
                    <li><a class="text-decoration-none" href="araclar.php">Araç Filosu</a></li>
                    <li><a class="text-decoration-none" href="stok-listesi.php">Fiyat Listesi</a></li>
                    <li><a class="text-decoration-none" href="iletisim.php">İletişim</a></li>
                </ul>
            </div>

            <div class="col-md-4 pt-5">
                <h2 class="h2 text-light border-bottom pb-3 border-light">Hakkımızda</h2>
                <p class="text-light">
                    Aurevia, premium araç kiralama deneyimidir. Seçkin filomuz, kusursuz hizmet anlayışımız ve kapınıza teslim konforuyla her yolculuğu ayrıcalığa dönüştürüyoruz.
                </p>
            </div>
        </div>
    </div>

    <div class="w-100 bg-black py-3">
        <div class="container">
            <div class="row pt-2">
                <div class="col-12">
                    <p class="text-left text-light">
                        Copyright &copy; <?= date('Y') ?> <strong>AUREVIA</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="assets/js/jq.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/dt.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="assets/js/fotorama.js"></script>

<script src="assets/js/templatemo.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/compare.js"></script>

<script src="assets/js/chart.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({ duration: 1000, once: true, offset: 100 });
</script>

<script>
    window.addEventListener('load', function() {
        var preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.style.opacity = '0';
            setTimeout(function() { preloader.style.display = 'none'; }, 500);
        }
    });
</script>

<script>
    const counters = document.querySelectorAll('.counter');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                const speed = 200; 
                const updateCount = () => {
                    const count = +counter.innerText;
                    const inc = target / speed;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 20); 
                    } else {
                        counter.innerText = target + "+"; 
                    }
                };
                updateCount();
                observer.unobserve(counter); 
            }
        });
    }, { threshold: 0.5 }); 
    counters.forEach(counter => observer.observe(counter));
</script>

<button id="backToTop" aria-label="Yukarı çık"><i class="fas fa-arrow-up"></i></button>
<script>
    (function () {
        var nav = document.getElementById('siteNav');
        var bar = document.getElementById('scroll-progress');
        var top = document.getElementById('backToTop');
        function onScroll() {
            var y = window.scrollY;
            var h = document.documentElement.scrollHeight - window.innerHeight;
            if (bar) bar.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
            if (nav) nav.classList.toggle('scrolled', y > 40);
            if (top) top.classList.toggle('show', y > 400);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        if (top) top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

        // Aktif menü öğesini işaretle
        var page = location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.site-nav .nav-link').forEach(function (a) {
            if (a.getAttribute('href') === page) a.classList.add('active');
        });
    })();
</script>

<a href="https://wa.me/905555555555?text=Merhaba,%20Aurevia%20araçları%20hakkında%20bilgi%20almak%20istiyorum." 
   target="_blank"
   style="position: fixed; bottom: 20px; right: 20px; background-color: #25d366; color: white; width: 60px; height: 60px; border-radius: 50%; text-align: center; line-height: 60px; font-size: 30px; z-index: 9999; box-shadow: 2px 2px 10px rgba(0,0,0,0.3); transition: transform 0.3s ease; display: flex; align-items: center; justify-content: center; text-decoration: none;">
    <i class="fab fa-whatsapp"></i>
</a>
<style>
    a[href*="wa.me"]:hover { transform: scale(1.1); box-shadow: 2px 4px 15px rgba(0,0,0,0.4) !important; }
</style>
</body>
</html>