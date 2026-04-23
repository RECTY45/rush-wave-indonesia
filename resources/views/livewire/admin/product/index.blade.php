<div>
    <x-slot name="title">Daftar Produk</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">Daftar Produk</x-slot>

    <x-slot name="button">
        <a href="{{ route('admin.product.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <i class="las la-plus fs-2"></i>
            Tambah Produk
        </a>
    </x-slot>

    <div class="row row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-body border-bottom py-3">
                    <x-alert />
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <x-datatable.search />
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model.live="filters.category">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th class="w-1">No.</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td><span class="text-muted">{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</span></td>
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            @if($product->image)
                                                <span class="avatar me-2" style="background-image: url({{ url('storage/' . $product->image) }})"></span>
                                            @else
                                                <span class="avatar me-2"><i class="las la-image"></i></span>
                                            @endif
                                            <div class="flex-fill">
                                                <div class="font-weight-medium">{{ $product->name }}</div>
                                                <div class="text-muted"><a href="#" class="text-reset">{{ $product->slug }}</a></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-purple-lt">{{ $product->category->name }}</span>
                                    </td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $product->stock }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" wire:click="toggleStatus({{ $product->id }})" {{ $product->status ? 'checked' : '' }}>
                                            <span class="badge {{ $product->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $product->status ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-list justify-content-end">
                                            <a href="{{ route('admin.product.show', $product->id) }}" class="btn btn-icon btn-info" title="Detail">
                                                <i class="las la-eye fs-2"></i>
                                            </a>
                                            <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-icon btn-primary" title="Edit">
                                                <i class="las la-edit fs-2"></i>
                                            </a>
                                            <button class="btn btn-icon btn-danger" onclick="confirmDelete({{ $product->id }})" title="Hapus">
                                                <i class="las la-trash fs-2"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data ditemukan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">Menampilkan <span>{{ $products->firstItem() ?? 0 }}</span> sampai <span>{{ $products->lastItem() ?? 0 }}</span> dari <span>{{ $products->total() }}</span> data</p>
                    <div class="ms-auto">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
