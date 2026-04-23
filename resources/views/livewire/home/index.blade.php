<div>
    <x-slot name="title">Beranda</x-slot>
    <x-slot name="pagePretitle">Ringkasan</x-slot>
    <x-slot name="pageTitle">Dashboard</x-slot>

<div class="row row-deck row-cards">
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Kategori</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['total_categories'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Sistem</div>
                        <div class="ms-auto">
                            <span class="text-green d-inline-flex align-items-center lh-1">
                                <i class="las la-tag fs-3 me-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Produk</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['total_products'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Katalog</div>
                        <div class="ms-auto">
                            <span class="text-blue d-inline-flex align-items-center lh-1">
                                <i class="las la-box fs-3 me-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Pengguna</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['total_users'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Tim</div>
                        <div class="ms-auto">
                            <span class="text-yellow d-inline-flex align-items-center lh-1">
                                <i class="las la-users fs-3 me-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Kontak Toko</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['total_contacts'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Lokasi</div>
                        <div class="ms-auto">
                            <span class="text-red d-inline-flex align-items-center lh-1">
                                <i class="las la-map-marker fs-3 me-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Log Aktivitas Terbaru</h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Aksi</th>
                                <th>Deskripsi</th>
                                <th>Waktu</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                                <tr>
                                    <td class="w-1">
                                        <div class="d-flex py-1 align-items-center">
                                            @if($activity->user)
                                                <span class="avatar me-2" style="background-image: url({{ $activity->user->avatarUrl() }})"></span>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">{{ $activity->user->username }}</div>
                                                </div>
                                            @else
                                                <span class="avatar me-2"><i class="las la-robot"></i></span>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">System</div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ str_contains($activity->action, 'Delete') ? 'bg-red-lt' : (str_contains($activity->action, 'Create') ? 'bg-green-lt' : 'bg-blue-lt') }}">
                                            {{ $activity->action }}
                                        </span>
                                    </td>
                                    <td class="text-muted">{{ $activity->description }}</td>
                                    <td class="text-nowrap">{{ $activity->created_at->diffForHumans() }}</td>
                                    <td class="text-nowrap text-muted">{{ $activity->ip_address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada aktivitas tercatat</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
