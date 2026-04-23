<div class="checkout-wrapper">
<div class="checkout-page">

    {{-- ====== CHECKOUT HEADER ====== --}}
    <div class="checkout-header">
        <a href="{{ route('landing.home') }}" class="checkout-logo">RUSH WAVE</a>
        <h1 class="checkout-title">Checkout</h1>
    </div>

    <div class="checkout-grid">

        {{-- =====================
             LEFT: FORM COLUMN
        ======================== --}}
        <div class="checkout-form-col">

            {{-- Mobile Product Preview (hidden on desktop) --}}
            <div class="checkout-product-mobile">
                <img src="{{ $productImage }}" alt="{{ $productName }}">
                <div>
                    <p class="checkout-product-name">{{ $productName }}</p>
                    <p class="checkout-product-qty">Qty: <span>{{ $qty }}</span></p>
                    <p class="checkout-product-total">{{ $formattedTotal }}</p>
                </div>
            </div>

            {{-- ---- Shipping Section ---- --}}
            <div class="checkout-section">
                <h2 class="checkout-section-title">
                    <i class="ri-truck-line"></i>
                    Informasi Pengiriman
                </h2>

                <div class="checkout-field">
                    <label for="checkout-country">Negara / Wilayah</label>
                    <select id="checkout-country">
                        <option value="Indonesia" selected>Indonesia</option>
                        <option value="Singapore">Singapore</option>
                        <option value="Malaysia">Malaysia</option>
                    </select>
                </div>

                <div class="checkout-field-row">
                    <div class="checkout-field">
                        <label for="checkout-first-name">Nama Depan</label>
                        <input type="text" id="checkout-first-name" placeholder="First name">
                    </div>
                    <div class="checkout-field">
                        <label for="checkout-last-name">Nama Belakang</label>
                        <input type="text" id="checkout-last-name" placeholder="Last name">
                    </div>
                </div>

                <div class="checkout-field">
                    <label for="checkout-address">Alamat Lengkap</label>
                    <input type="text" id="checkout-address" placeholder="Jl. Contoh No. 123, Jakarta">
                </div>

                <div class="checkout-field-row">
                    <div class="checkout-field">
                        <label for="checkout-postal">Kode Pos</label>
                        <input type="text" id="checkout-postal" placeholder="12345">
                    </div>
                    <div class="checkout-field">
                        <label for="checkout-phone">Nomor WhatsApp</label>
                        <input type="tel" id="checkout-phone" placeholder="+62 812 3456 7890">
                    </div>
                </div>
            </div>

            {{-- ---- Payment Section ---- --}}
            <div class="checkout-payment-card">
                <h2 class="checkout-payment-title">Scan QRIS untuk Bayar</h2>
                <p class="checkout-payment-sub">Selesaikan pembayaran menggunakan aplikasi e-wallet Anda, lalu klik tombol konfirmasi di bawah.</p>

                <div class="checkout-qris-wrapper">
                    <div class="checkout-qris-frame">
                        <img 
                            src="{{ $Qris }}"
                            alt="QRIS Payment">
                    </div>
                </div>
            </div>

                <button class="checkout-confirm-btn" onclick="confirmPayment()">
                    <span>Konfirmasi Pembayaran</span>
                </button>
                <p class="checkout-confirm-note">Pembayaran diproses melalui QRIS resmi</p>
            </div>

        </div>{{-- /checkout-form-col --}}

        {{-- =====================
             RIGHT: ORDER SUMMARY
        ======================== --}}
        <div class="checkout-summary-col">
            <div class="checkout-summary-sticky">
                <div class="checkout-summary-card">
                    <h2 class="checkout-summary-heading">
                        <i class="ri-shopping-bag-line"></i>
                        Ringkasan Pesanan
                    </h2>

                    {{-- Product Row --}}
                    <div class="checkout-summary-item">
                        <div class="checkout-summary-img-wrap">
                            <img src="{{ $productImage }}" alt="{{ $productName }}">
                            <span class="checkout-qty-badge" id="display-qty">{{ $qty }}</span>
                        </div>
                        <div class="checkout-summary-item-info">
                            <p class="checkout-summary-item-name">{{ $productName }}</p>
                            <p class="checkout-summary-item-variant">{{ $categoryName }}</p>
                        </div>
                        <p class="checkout-summary-item-price">{{ $formattedUnit }}</p>
                    </div>

                    {{-- Totals --}}
                    <div class="checkout-summary-totals">
                        <div class="checkout-summary-row">
                            <span>Subtotal</span>
                            <span>{{ $formattedTotal }}</span>
                        </div>
                        <div class="checkout-summary-row">
                            <span>Pengiriman (Standard)</span>
                            <span class="checkout-free-shipping">GRATIS</span>
                        </div>
                        <div class="checkout-summary-total-row">
                            <span>Total</span>
                            <div style="text-align:right;">
                                <p class="checkout-currency">IDR</p>
                                <p class="checkout-grand-total">{{ $formattedTotal }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Trust Badges --}}
                <div class="checkout-trust-badges">
                    <img src="https://img.icons8.com/color/48/visa.png" width="36" alt="Visa">
                    <img src="https://img.icons8.com/color/48/mastercard.png" width="36" alt="Mastercard">
                    <img src="https://img.icons8.com/color/100/paypal.png" width="36" alt="PayPal">
                </div>
            </div>
        </div>{{-- /checkout-summary-col --}}

    </div>{{-- /checkout-grid --}}
</div>{{-- /checkout-page --}}

{{-- WhatsApp Confirmation Script --}}
<script>
    const qty         = {{ $qty }};
    const unitPrice   = {{ $unitPrice }};
    const productName = "{{ $productName }}";
    const total       = unitPrice * qty;
    const formattedTotal = 'Rp ' + total.toLocaleString('id-ID');

    function confirmPayment() {
        const country   = document.getElementById('checkout-country').value;
        const firstName = document.getElementById('checkout-first-name').value.trim();
        const lastName  = document.getElementById('checkout-last-name').value.trim();
        const address   = document.getElementById('checkout-address').value.trim();
        const postal    = document.getElementById('checkout-postal').value.trim();
        const phone     = document.getElementById('checkout-phone').value.trim();

        if (!firstName || !address || !phone) {
            alert('Silakan lengkapi nama, alamat, dan nomor WhatsApp Anda.');
            return;
        }

        const fullName = [firstName, lastName].filter(Boolean).join(' ');
        const message =
`Checkout Order
--------------------------
Produk: ${productName}
Qty: ${qty}
Total: ${formattedTotal}
--------------------------
Informasi Pengiriman:
Nama: ${fullName}
Alamat: ${address}
Negara: ${country}
Kode Pos: ${postal}
Nomor WA: ${phone}`;

        const encoded = encodeURIComponent(message);
        window.open(`https://api.whatsapp.com/send/?phone=6285183840464&text=${encoded}&type=phone_number&app_absent=0`, '_blank');
    }
</script>
</div>
