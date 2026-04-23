<div>
    <!-- Product Hero -->
    <section class="product-hero">
        <div class="container">
            <p class="breadcrumb">Koleksi Kami</p>
            <h1>Semua Produk</h1>
            <p style="color:#aaa; font-size:16px; margin-top:10px;">Temukan boat RC premium terbaik dari Rush Wave Indonesia.</p>
        </div>
    </section>

    <!-- Filter & Search -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-bar">
                <!-- Category Tabs -->
                <div class="filter-categories">
                    <button
                        class="filter-btn {{ $activeCategory === '' ? 'active' : '' }}"
                        wire:click="setCategory('')">
                        Semua Produk
                    </button>
                    @foreach($categories as $cat)
                    <button
                        class="filter-btn {{ $activeCategory === $cat->slug ? 'active' : '' }}"
                        wire:click="setCategory('{{ $cat->slug }}')">
                        {{ $cat->name }}
                    </button>
                    @endforeach
                </div>

                <!-- Search -->
                <div class="filter-search">
                    <i class="ri-search-line search-icon"></i>
                    <input type="text" wire:model.live.debounce.400ms="search"
                        class="search-input" placeholder="Cari produk...">
                </div>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="products-section">
        <div class="container">
            @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                <article class="product-item">
                    <a href="{{ route('landing.detail', $product->slug) }}" style="text-decoration:none; color:inherit; display:contents;">
                        <div class="product-item__image">
                            @if($product->image)
                                <img src="{{ url('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <img src="{{ asset('assets/images/landing/boat-v1.png') }}" alt="{{ $product->name }}" loading="lazy">
                            @endif

                            @if($product->stock <= 0)
                                <span class="product-item__badge" style="background:#ef4444;">Habis</span>
                            @else
                                <span class="product-item__badge">Tersedia</span>
                            @endif
                        </div>

                        <div class="product-item__info">
                            <p class="product-item__category">{{ $product->category->name ?? '' }}</p>
                            <h2 class="product-item__title">{{ $product->name }}</h2>
                            <p class="product-item__price">{{ $product->formatted_price }}</p>

                            @if($product->rating)
                            <div style="display:flex; align-items:center; gap:4px; margin-bottom:15px;">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="{{ $s <= floor($product->rating) ? 'las la-star' : 'lar la-star' }}"
                                       style="color:#facc15; font-size:14px;"></i>
                                @endfor
                                <span style="color:#666; font-size:13px; margin-left:4px;">{{ number_format($product->rating, 1) }}</span>
                            </div>
                            @endif

                            <div class="product-item__cta">
                                <div class="btn-full" style="text-align:center;">Lihat Detail →</div>
                            </div>
                        </div>
                    </a>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links() }}
            </div>

            @else
            <div class="text-center py-5" style="color:#555;">
                <i class="las la-box-open" style="font-size:64px; display:block; margin-bottom:20px;"></i>
                <h3 style="color:#888;">Produk tidak ditemukan</h3>
                <p style="color:#555;">Coba pilih kategori lain atau hapus pencarian.</p>
                @if($activeCategory || $search)
                <button class="btn primary" wire:click="setCategory('')" style="margin-top:20px;">Lihat Semua Produk</button>
                @endif
            </div>
            @endif
        </div>
    </section>
</div>
