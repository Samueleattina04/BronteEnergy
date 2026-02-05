<footer class="footer">
    <!-- Main Footer -->
    <div class="footer-main">
        <div class="container">
            <div class="row gy-4">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <h3 class="footer-logo">
                            <span class="brand-main">L.S.C.</span>
                            <span class="brand-sub">Brontenergy</span>
                        </h3>
                        <p class="footer-description">
                            Vendita di materiale elettrico civile e industriale, idraulica, termoidraulica, climatizzazione.
                            Progettazione e installazione impianti fotovoltaici e solari termici.
                        </p>
                        <div class="footer-vat">
                            <i class="bi bi-building me-2"></i>P.IVA: 04554790875
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h4 class="footer-title">Link Rapidi</h4>
                    <ul class="footer-links">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#chi-siamo">Chi Siamo</a></li>
                        <li><a href="#servizi">Servizi</a></li>
                        <li><a href="#contatti">Contatti</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="footer-title">I Nostri Servizi</h4>
                    <ul class="footer-links">
                        <li><a href="#servizi">Fotovoltaico</a></li>
                        <li><a href="#servizi">Climatizzazione</a></li>
                        <li><a href="#servizi">Materiale Elettrico</a></li>
                        <li><a href="#servizi">Videosorveglianza</a></li>
                        <li><a href="#servizi">Automazione</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="footer-title">Contattaci</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="bi bi-geo-alt"></i>
                            <span>Viale John Kennedy, Zona Artigianale<br>95034 BRONTE (CT)</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:+39095693353">095 693353</a>
                        </li>
                        <li>
                            <i class="bi bi-phone"></i>
                            <a href="tel:+393483443003">348 3443003</a>
                        </li>
                        <li>
                            <i class="bi bi-envelope"></i>
                            <a href="mailto:lscsrl.elettroingros3@gmail.com">lscsrl.elettroingros3@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} L.S.C. Srl - Gruppo Brontenergy. Tutti i diritti riservati.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <a href="{{ route('privacy') }}" class="footer-legal-link">Privacy Policy</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
