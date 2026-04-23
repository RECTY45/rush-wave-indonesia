<div>
<main class="pd-container container">

    {{-- ===== HERO: Gallery + Info ===== --}}
    <section class="pd-hero">

        {{-- Left: Gallery --}}
        <div class="pd-gallery">
            <div class="pd-thumbnails">
                @foreach($gallery as $thumb)
                    <div class="pd-thumb {{ $mainImage === $thumb['src'] ? 'active' : '' }}"
                         wire:click="selectImage('{{ $thumb['src'] }}')"
                         style="cursor:pointer;">
                        <img src="{{ $thumb['src'] }}" alt="{{ $thumb['alt'] }}">
                    </div>
                @endforeach
            </div>
            <div class="pd-main-image">
                <img src="{{ $mainImage }}" id="main-product-img" alt="{{ $product->name }}" wire:key="{{ $mainImage }}">
                <div class="pd-zoom-icon"><i class="ri-zoom-in-line"></i></div>
            </div>
        </div>

        {{-- Right: Info --}}
        <div class="pd-info">
            <p class="pd-brand">RUSH WAVE | {{ $product->category->name ?? 'PRODUK' }}</p>
            <h1 class="pd-title">{{ $product->name }}</h1>

            <div class="pd-pricing">
                <span class="pd-price-now">{{ $product->formatted_price }}</span>
            </div>

            {{-- Rating --}}
            @if($product->rating)
            <div class="pd-rating">
                @for($s = 1; $s <= 5; $s++)
                    @if($s <= floor($product->rating))
                        <i class="ri-star-fill"></i>
                    @elseif($s - $product->rating < 1)
                        <i class="ri-star-half-fill"></i>
                    @else
                        <i class="ri-star-line"></i>
                    @endif
                @endfor
                <span>{{ number_format($product->rating, 1) }} / 5.0</span>
            </div>
            @endif

            {{-- SKU & Stock --}}
            <div style="display:flex; gap:20px; margin-bottom:20px; font-size:13px;">
                @if($product->sku)
                <span style="color:#555;">SKU: <span style="color:#aaa;">{{ $product->sku }}</span></span>
                @endif
                <span style="color:#555;">Stok:
                    <span style="color:{{ $product->stock > 0 ? 'var(--primary)' : '#ef4444' }}; font-weight:700;">
                        {{ $product->stock > 0 ? $product->stock . ' unit' : 'Habis' }}
                    </span>
                </span>
            </div>

            @if($product->short_description)
            <p style="color:#888; line-height:1.8; margin-bottom:30px; font-size:15px;">
                {{ $product->short_description }}
            </p>
            @endif

            <div class="pd-controls">
                <div class="qty-picker">
                    <span class="qty-label">JUMLAH</span>
                    <div class="qty-box">
                        <button type="button" wire:click="decrementQty">-</button>
                        <input type="text" value="{{ $qty }}" readonly>
                        <button type="button" wire:click="incrementQty">+</button>
                    </div>
                </div>

                <div class="pd-actions">
                    @if($product->stock > 0)
                    <a href="{{ route('landing.checkout') }}?qty={{ $qty }}&product={{ $product->slug }}"
                       class="btn-pd solid-neon"
                       style="text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">
                        <i class="ri-shopping-cart-line me-2"></i> Beli Sekarang
                    </a>
                    @if($store?->whatsapp)
                    @php
                        $waNumber = preg_replace('/\D/', '', $store->whatsapp);
                        $waMsg = urlencode("Halo, saya tertarik dengan produk *{$product->name}* (Qty: {$qty}). Mohon info lebih lanjut.");
                    @endphp
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}"
                       target="_blank"
                       class="btn-pd outline-neon"
                       style="text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">
                        <i class="ri-whatsapp-line me-2"></i> WhatsApp Order
                    </a>
                    @endif
                    @else
                    <button class="btn-pd" style="background:#222; color:#555; border:none; cursor:not-allowed;">
                        Stok Habis
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== QUICK SPECS BAR (Dynamic) ===== --}}
    @if($product->specs->count() > 0)
    <section class="pd-specs-bar">
        @foreach($product->specs as $spec)
        <div class="spec-item">
            <div>
                <span class="spec-label">{{ $spec->label }}</span>
                <span class="spec-value">{{ $spec->value }}{{ $spec->unit ? ' ' . strtoupper($spec->unit) : '' }}</span>
            </div>
        </div>
        @endforeach
    </section>
    @endif

    {{-- ===== STORYTELLING SECTIONS (Dynamic) ===== --}}
    @if($product->sections->count() > 0)
    <div class="pd-storytelling">
        @foreach($product->sections as $section)
        <section class="story-row {{ $section->image_position === 'right' ? 'reverse' : '' }} fade-up">
            @if($section->image)
            <div class="story-img">
                <img src="{{ url('storage/' . $section->image) }}" alt="{{ $section->title }}">
            </div>
            @endif
            <div class="story-content">
                <h2>{{ $section->title }}</h2>
                @if($section->description)
                <p>{{ $section->description }}</p>
                @endif
            </div>
        </section>
        @endforeach
    </div>
    @endif

    {{-- ===== PACKAGES (Dynamic) ===== --}}
    @if($product->packages->count() > 0)
    <section class="pd-accessories">
        <div class="acc-img">
            {{-- Show first gallery image or thumbnail as package visual --}}
            @if($product->images->count() > 0)
                <img src="{{ url('storage/' . $product->images->first()->image) }}" alt="{{ $product->name }}">
            @elseif($product->image)
                <img src="{{ url('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <img src="{{ asset('assets/images/landing/Standard accessories.png') }}" alt="Aksesoris">
            @endif
        </div>
        <div class="acc-info">
            @foreach($product->packages as $package)
            <h2>{{ $package->title }}</h2>
            <p style="color:#888; margin-bottom:20px;">Setiap pembelian {{ $product->name }} mencakup paket lengkap siap pakai:</p>
            <ul class="acc-list">
                @foreach($package->items as $item)
                <li>{{ $item->item }}</li>
                @endforeach
            </ul>
            @if(!$loop->last)
            <hr style="border-color:#111; margin: 30px 0;">
            @endif
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== RELATED PRODUCTS ===== --}}
    @php
        $related = \App\Models\Product::with('category')
            ->where('status', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
    @endphp
    @if($related->count() > 0)
    <section class="pd-match fade-up">
        <h2 style="font-size:36px; font-weight:900; margin-bottom:40px; text-transform:uppercase; letter-spacing:-1px; font-style:italic;">
            Produk Serupa
        </h2>
        <div class="match-grid">
            @foreach($related as $rel)
            <div class="product-card" style="padding:20px; background:#0f0f0f; border-radius:20px; border:1px solid rgba(255,255,255,0.05);">
                @if($rel->image)
                    <img src="{{ url('storage/' . $rel->image) }}" alt="{{ $rel->name }}"
                         style="border-radius:15px; margin-bottom:20px; width:100%; height:180px; object-fit:contain; padding:10px;">
                @else
                    <img src="{{ asset('assets/images/landing/boat-v1.png') }}" alt="{{ $rel->name }}"
                         style="border-radius:15px; margin-bottom:20px; width:100%; height:180px; object-fit:contain; padding:10px;">
                @endif
                <p style="font-size:13px; font-weight:800;">{{ Str::upper($rel->name) }}</p>
                <p style="color:var(--primary); font-size:12px; margin-top:5px;">{{ $rel->formatted_price }}</p>
                <a href="{{ route('landing.detail', $rel->slug) }}"
                   style="display:block; margin-top:20px; padding:10px 20px; border:1px solid rgba(155,203,60,0.3); color:var(--primary); font-size:10px; font-weight:800; text-align:center; border-radius:30px; text-decoration:none;">
                    LIHAT DETAIL
                </a>
            </div>
            @endforeach
        </div>
    </section>
    @endif

</main>
</div>
