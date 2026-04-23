<div>
    <x-slot name="title">Kategori Produk</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">Kategori Produk</x-slot>

    <x-slot name="button">
        <a href="{{ route('admin.category.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <i class="las la-plus fs-2"></i>
            Tambah Kategori
        </a>
    </x-slot>

    <div class="card">
        <div class="card-body border-bottom py-3">
            <x-alert />
            <div class="d-flex">
                <div class="text-muted">
                    Tampilkan
                    <div class="mx-2 d-inline-block">
                        <input type="text" class="form-control form-control-sm" value="10" size="3" aria-label="Invoices count" disabled>
                    </div>
                    data
                </div>
                <div class="ms-auto text-muted">
                    Cari:
                    <div class="ms-2 d-inline-block">
                        <x-datatable.search />
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                    <tr>
                        <th class="w-1">No.</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><span class="text-muted">{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</span></td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" wire:click="toggleStatus({{ $category->id }})" {{ $category->status ? 'checked' : '' }}>
                                    <span class="badge {{ $category->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $category->status ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-list justify-content-end">
                                    <a href="{{ route('admin.category.edit', $category->id) }}" class="btn btn-icon btn-primary" title="Edit">
                                        <i class="las la-edit fs-2"></i>
                                    </a>
                                    <button class="btn btn-icon btn-danger" onclick="confirmDelete({{ $category->id }}, 'Semua produk dalam kategori ini juga akan terhapus!')" title="Hapus">
                                        <i class="las la-trash fs-2"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-muted">Menampilkan <span>{{ $categories->firstItem() ?? 0 }}</span> sampai <span>{{ $categories->lastItem() ?? 0 }}</span> dari <span>{{ $categories->total() }}</span> data</p>
            <div class="ms-auto">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
