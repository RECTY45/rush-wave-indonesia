<section class="hero" style="position: relative; overflow: hidden;">
    <video
        autoplay
        muted
        loop
        playsinline
        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;"
    >
        <source src="https://rush-wave.com/cdn/shop/videos/c/vp/d9eafcb6b08d4a358e7f229f79539d08/d9eafcb6b08d4a358e7f229f79539d08.HD-1080p-7.2Mbps-80795143.mp4?v=0" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="container content">
        <p class="sub-hero">Electric Water Sports · {{ date('Y') }}</p>
        <h1>RIDE THE FUTURE</h1>
        <button class="btn primary" onclick="location.href='{{ route('landing.product') }}'">LIHAT SEMUA PRODUK</button>
    </div>
</section>
