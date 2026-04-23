<div>
    <x-slot name="title">Manajemen Pengguna</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">Manajemen Pengguna</x-slot>

    <x-slot name="button">
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <i class="las la-plus fs-2"></i>
            Tambah Pengguna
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
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><span class="text-muted">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</span></td>
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar me-2" style="background-image: url({{ $user->avatarUrl() }})"></span>
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">{{ $user->name ?? $user->username }}</div>
                                        <div class="text-muted"><a href="#" class="text-reset">{{ $user->username }}</a></div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-blue-lt">{{ $user->role }}</span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" wire:click="toggleStatus({{ $user->id }})" {{ $user->status ? 'checked' : '' }}>
                                    <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-list justify-content-end">
                                    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-icon btn-primary" title="Edit">
                                        <i class="las la-edit fs-2"></i>
                                    </a>
                                    <button class="btn btn-icon btn-danger" onclick="confirmDelete({{ $user->id }})" title="Hapus">
                                        <i class="las la-trash fs-2"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-muted">Menampilkan <span>{{ $users->firstItem() ?? 0 }}</span> sampai <span>{{ $users->lastItem() ?? 0 }}</span> dari <span>{{ $users->total() }}</span> data</p>
            <div class="ms-auto">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
