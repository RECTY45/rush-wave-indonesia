<footer class="footer">
    <div class="container">

        <!-- Top: Newsletter + Read More -->
        <div class="footer__top">

            <!-- Read More Links -->
            <div class="footer__links-block">
                <p class="footer__links-title">READ MORE</p>
                <ul class="footer__links-list">
                    <li><a href="{{ route('landing.home') }}">Beranda</a></li>
                    <li><a href="{{ route('landing.product') }}">Produk</a></li>
                    <li><a href="{{ route('landing.support') }}">Dukungan</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Contact Information</a></li>
                    <li><a href="#">Refund Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="footer__divider"></div>

        <!-- Bottom Bar -->
        <div class="footer__bottom">
            <!-- Left: Social + Copyright -->
            <div class="footer__bottom-left">
                <div class="footer__social">
                    <a href="#"><i class="ri-facebook-fill ri-xl"></i></a>
                    <a href="#"><i class="ri-youtube-fill ri-xl"></i></a>
                </div>
                <p class="footer__copy">© {{ date('Y') }}. <span>{{ config('const.app_name') }}.</span></p>
            </div>

            <!-- Right: Localization + Payment -->
            <div class="footer__bottom-right">
                <div class="footer__localizations">
                    <button class="footer__loc-btn" type="button">
                        <img src="https://flagcdn.com/w20/id.png" width="18" alt="Indonesia">
                        <span>Indonesia Rp.</span>
                        <i class="ri-arrow-down-s-line"></i>
                    </button>
                    <button class="footer__loc-btn" type="button">
                        <span>Indonesia</span>
                    </button>
                </div>
                <ul class="footer__payment-icons">
                    <li><img src="https://img.icons8.com/color/48/amex.png" alt="Amex"></li>
                    <li><img src="https://img.icons8.com/color/48/mastercard.png" alt="Mastercard"></li>
                    <li><img src="https://img.icons8.com/color/48/diners-club.png" alt="Diners"></li>
                    <li><img src="https://img.icons8.com/color/48/discover.png" alt="Discover"></li>
                    <li><img src="https://img.icons8.com/color/48/jcb.png" alt="JCB"></li>
                    <li><img src="https://img.icons8.com/color/48/mastercard.png" alt="Mastercard"></li>
                    <li><img src="https://img.icons8.com/color/100/visa.png" alt="Visa"></li>
                </ul>
            </div>
        </div>

    </div>
</footer>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/6285183840464" class="whatsapp-float" target="_blank">
    <i class="ri-whatsapp-line"></i>
</a>
