<section class="contact-section">
    <div class="container">
        <div class="contact-layout">

            <!-- Contact Info -->
            <div class="contact-info fade-up">
                <h2>Hubungi Kami</h2>
                <p>Punya pertanyaan spesifik atau butuh bantuan teknis langsung? Tim kami siap membantu Anda kapan pun.</p>

                <div class="contact-methods">
                    @if($store)
                        <div class="contact-method">
                            <i class="ri-whatsapp-line"></i>
                            <div>
                                <h4>WHATSAPP</h4>
                                @php
                                    $wa = $store->whatsapp ?? '';
                                    // Format: 62XXXXXXXXXX -> +62 XXX-XXXX-XXXX
                                    if ($wa) {
                                        $digits = preg_replace('/\D/', '', $wa);
                                        if (str_starts_with($digits, '62') && strlen($digits) >= 10) {
                                            $local = substr($digits, 2);
                                            $wa = '+62 ' . substr($local, 0, 3) . '-' . substr($local, 3, 4) . '-' . substr($local, 7);
                                        }
                                    }
                                @endphp
                                <p>{{ $wa ?: 'Belum Tersedia' }}</p>
                            </div>
                        </div>
                        <div class="contact-method">
                            <i class="ri-mail-line"></i>
                            <div>
                                <h4>EMAIL</h4>
                                <p>{{ $store->email ?? 'Belum Tersedia' }}</p>
                            </div>
                        </div>
                        <div class="contact-method" style="align-items: flex-start;">
                            <i class="ri-map-pin-line" style="flex-shrink: 0; margin-top: 4px;"></i>
                            <div>
                                <h4>LOKASI</h4>
                                <p style="white-space: normal; line-height: 1.5; font-size: 15px;">{{ $store->address ?? 'Belum Tersedia' }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form fade-up">
                <form id="supportForm">
                    <div class="contact-form__row">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat Email</label>
                            <input type="email" placeholder="email@contoh.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Subjek</label>
                        <input type="text" placeholder="Apa yang bisa kami bantu?">
                    </div>
                    <div class="form-group">
                        <label>Pesan Anda</label>
                        <textarea rows="5" placeholder="Tuliskan detail pertanyaan atau kendala Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn primary" style="width:100%; margin-top:10px;">Kirim Pesan</button>
                </form>
            </div>

        </div>
    </div>
</section>
