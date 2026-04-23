@props(['categories'])

<section class="collection-list" id="products" style="padding: 80px 0; background: #000;">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header" style="margin-bottom: 50px;">
            <h2 class="section-title" style="font-size: 28px; font-weight: 700; color: var(--primary); text-align: left; text-transform: capitalize; margin-bottom: 10px;">
                Daftar Produk
            </h2>
        </div>

        <div class="product-grid-premium" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
            @foreach($categories as $category)
                @foreach($category->products as $product)
                    <div class="glow-product-card" style="position: relative; background: #0f0f0f; border-radius: 20px; overflow: hidden; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer; display: flex; flex-direction: column;" onclick="window.location.href='{{ route('landing.detail', $product->slug) }}'">
                        
                        <!-- Badge: TERSEDIA / HABIS -->
                        <div class="product-badge" style="position: absolute; top: 20px; left: 20px; z-index: 10; padding: 6px 14px; border-radius: 6px; font-size: 11px; font-weight: 900; letter-spacing: 1px; background: {{ $product->stock > 0 ? 'var(--primary)' : '#ef4444' }}; color: #000; text-transform: uppercase;">
                            {{ $product->stock > 0 ? 'TERSEDIA' : 'HABIS' }}
                        </div>

                        <!-- Image Area -->
                        <div class="glow-image-wrapper" style="position: relative; aspect-ratio: 4/3; overflow: hidden; background: rgba(255,255,255,0.02); display: flex; align-items: center; justify-content: center; padding: 30px;">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain; transition: all 0.6s ease;">
                        </div>

                        <!-- Info Area -->
                        <div class="glow-info" style="padding: 30px; background: #0f0f0f;">
                            <p style="color: var(--primary); font-size: 12px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px;">
                                {{ $category->name }}
                            </p>
                            <h3 style="color: #fff; font-size: 22px; font-weight: 800; margin-bottom: 10px; line-height: 1.2; text-transform: uppercase;">
                                {{ $product->name }}
                            </h3>
                            <p style="color: rgba(255,255,255,0.6); font-size: 18px; font-weight: 500; font-family: 'Inter', sans-serif;">
                                {{ $product->formatted_price }}
                            </p>

                            <!-- Subtle Button -->
                            <div style="margin-top: 25px; display: flex; align-items: center; gap: 10px; color: var(--primary); font-weight: 800; font-size: 13px;">
                                BELI SEKARANG <i class="las la-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <style>
        .glow-product-card {
            border: 1px solid rgba(155, 203, 60, 0.1);
        }
        
        .glow-product-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(155, 203, 60, 0.3), inset 0 0 10px rgba(155, 203, 60, 0.05);
        }

        .glow-product-card:hover .glow-image-wrapper img {
            transform: scale(1.1) rotate(-3deg);
        }

        .glow-product-card:hover .glow-info h3 {
            color: var(--primary);
        }

        .glow-product-card:hover .product-badge {
            box-shadow: 0 0 15px var(--primary);
        }
    </style>
</section>
