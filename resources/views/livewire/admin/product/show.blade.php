<div>
    <x-slot name="title">Detail Produk</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">Detail Produk: {{ $product->name }}</x-slot>

    <div class="row row-cards">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Gambar Utama</label>
                        @if($product->image)
                            <img src="{{ url('storage/' . $product->image) }}" class="img-fluid rounded border" alt="{{ $product->name }}">
                        @else
                            <div class="empty border rounded" style="height: 200px">
                                <div class="empty-icon">
                                    <i class="las la-image fs-1"></i>
                                </div>
                                <p class="empty-title">Tidak ada gambar</p>
                            </div>
                        @endif
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Status</span>
                            <span class="badge {{ $product->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Kategori</span>
                            <span class="badge bg-purple-lt">{{ $product->category->name }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Stok</span>
                            <span class="badge {{ $product->stock > 0 ? 'bg-green-lt' : 'bg-red-lt' }}">{{ $product->stock }} Item</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Harga</span>
                            <span class="font-weight-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-primary w-100">
                        <i class="las la-edit me-2"></i> Sunting Produk
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Produk</h3>
                    <div class="card-actions">
                        <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">
                            <i class="las la-arrow-left me-2"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-muted">Nama Produk</label>
                            <div class="h3">{{ $product->name }}</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted">Slug (URL)</label>
                            <div class="text-reset">{{ $product->slug }}</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted">Deskripsi Singkat</label>
                            <div class="markdown">
                                {!! nl2br(e($product->short_description)) ?: '<span class="text-muted italic">Tidak ada deskripsi singkat</span>' !!}
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <label class="form-label text-muted">Deskripsi Lengkap</label>
                            <div class="markdown border p-3 rounded bg-light">
                                {!! nl2br(e($product->description)) ?: '<span class="text-muted italic">Tidak ada deskripsi lengkap</span>' !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
