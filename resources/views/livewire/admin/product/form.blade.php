<div>
    <x-slot name="title">{{ $isEdit ? 'Sunting Produk' : 'Tambah Produk' }}</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">{{ $isEdit ? 'Sunting Produk' : 'Tambah Produk' }}</x-slot>

    <form wire:submit.prevent="save">
        <x-alert />

        {{-- Tab Navigation --}}
        <div class="card mb-3">
            <div class="card-header p-0">
                <ul class="nav nav-tabs card-header-tabs" style="flex-wrap: nowrap; overflow-x: auto;">
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'info' ? 'active' : '' }}" wire:click.prevent="$set('activeTab','info')" href="#" style="white-space:nowrap">
                            <i class="las la-info-circle me-1"></i> Info Dasar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'gallery' ? 'active' : '' }}" wire:click.prevent="$set('activeTab','gallery')" href="#" style="white-space:nowrap">
                            <i class="las la-images me-1"></i> Galeri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'specs' ? 'active' : '' }}" wire:click.prevent="$set('activeTab','specs')" href="#" style="white-space:nowrap">
                            <i class="las la-tachometer-alt me-1"></i> Spesifikasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'sections' ? 'active' : '' }}" wire:click.prevent="$set('activeTab','sections')" href="#" style="white-space:nowrap">
                            <i class="las la-layer-group me-1"></i> Konten Section
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'packages' ? 'active' : '' }}" wire:click.prevent="$set('activeTab','packages')" href="#" style="white-space:nowrap">
                            <i class="las la-box me-1"></i> Paket Aksesori
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════ --}}
        {{-- TAB 1: INFO DASAR --}}
        {{-- ══════════════════════════════════════════════════ --}}
        @if($activeTab === 'info')
        <div class="card">
            <div class="card-header"><h3 class="card-title">Info Dasar Produk</h3></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <x-form.input wire:model.live="name" name="name" label="Nama Produk" placeholder="Masukkan nama produk" required />
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label required">Kategori</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" wire:model="category_id">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-8">
                        <x-form.input wire:model="slug" name="slug" label="Slug URL" placeholder="Slug otomatis dari nama" required />
                    </div>
                    <div class="col-md-4">
                        <x-form.input wire:model="sku" name="sku" label="SKU / Kode Produk" placeholder="Contoh: RWI-BV1-001" />
                    </div>
                    <div class="col-md-4">
                        <x-form.input wire:model="price" name="price" label="Harga (Rp)" type="number" placeholder="Contoh: 1500000" required />
                    </div>
                    <div class="col-md-4">
                        <x-form.input wire:model="stock" name="stock" label="Stok" type="number" placeholder="0" required />
                    </div>
                    <div class="col-md-2">
                        <x-form.input wire:model="rating" name="rating" label="Rating (0-5)" type="number" step="0.1" placeholder="5.0" />
                    </div>
                    <div class="col-md-2">
                        <x-form.input wire:model="sort_order" name="sort_order" label="Urutan Tampil" type="number" placeholder="0" />
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control @error('short_description') is-invalid @enderror"
                                rows="2" wire:model="short_description"
                                placeholder="Deskripsi singkat (maks. 500 karakter)"></textarea>
                            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Lengkap</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                rows="6" wire:model="description"
                                placeholder="Deskripsi lengkap produk"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Gambar Thumbnail Utama</label>
                            <div class="d-flex align-items-center gap-3">
                                @if($image)
                                    <span class="avatar avatar-xl rounded" style="background-image: url({{ $image->temporaryUrl() }})"></span>
                                @elseif($imageUrl)
                                    <span class="avatar avatar-xl rounded" style="background-image: url({{ $imageUrl }})"></span>
                                @else
                                    <span class="avatar avatar-xl rounded"><i class="las la-image fs-1"></i></span>
                                @endif
                                <div class="flex-grow-1">
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" wire:model="image" accept="image/*">
                                    <small class="text-muted">Maks 2MB. Format: JPG, PNG, WEBP</small>
                                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Status Tampil</label>
                            <label class="form-switch" style="display:flex; align-items:center; gap:10px; margin-top:8px;">
                                <input class="form-check-input" type="checkbox" wire:model="status" style="width:2.5rem; height:1.25rem;">
                                <span class="form-check-label fw-semibold">{{ $status ? 'Aktif' : 'Nonaktif' }}</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ══════════════════════════════════════════════════ --}}
        {{-- TAB 2: GALERI --}}
        {{-- ══════════════════════════════════════════════════ --}}
        @if($activeTab === 'gallery')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Galeri Produk</h3>
                <div class="card-options">
                    <small class="text-muted">Tambah gambar untuk slider galeri pada halaman detail</small>
                </div>
            </div>
            <div class="card-body">
                {{-- Existing images --}}
                @if(count($existingImages) > 0)
                <div class="mb-4">
                    <label class="form-label fw-semibold">Gambar Tersimpan</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($existingImages as $i => $img)
                        <div class="position-relative">
                            <img src="{{ $img['url'] }}" style="width:100px;height:100px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                            <button type="button" class="btn btn-danger btn-sm position-absolute"
                                style="top:-8px;right:-8px;width:22px;height:22px;padding:0;line-height:1;border-radius:50%;"
                                wire:click="removeExistingImage({{ $i }})"
                                wire:confirm="Hapus gambar ini?">
                                <i class="las la-times" style="font-size:12px;"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Upload new --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tambah Gambar Baru</label>
                    <input type="file" class="form-control @error('gallery.*') is-invalid @enderror"
                        wire:model="gallery" multiple accept="image/*">
                    <small class="text-muted">Bisa pilih banyak gambar sekaligus. Maks 2MB/gambar.</small>
                    @error('gallery.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                {{-- Preview new uploads --}}
                @if(count($gallery) > 0)
                <div class="d-flex flex-wrap gap-2">
                    @foreach($gallery as $img)
                        @if($img)
                        <img src="{{ $img->temporaryUrl() }}" style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:2px solid var(--tblr-primary);">
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- ══════════════════════════════════════════════════ --}}
        {{-- TAB 3: SPESIFIKASI --}}
        {{-- ══════════════════════════════════════════════════ --}}
        @if($activeTab === 'specs')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Spesifikasi Angka</h3>
                <div class="card-options">
                    <button type="button" class="btn btn-sm btn-primary" wire:click="addSpec">
                        <i class="las la-plus me-1"></i> Tambah Spesifikasi
                    </button>
                </div>
            </div>
            <div class="card-body">
                @forelse($specs as $i => $spec)
                <div class="row g-2 mb-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" wire:model="specs.{{ $i }}.label" placeholder="Contoh: Kecepatan">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nilai</label>
                        <input type="text" class="form-control" wire:model="specs.{{ $i }}.value" placeholder="Contoh: 25">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" class="form-control" wire:model="specs.{{ $i }}.unit" placeholder="Contoh: km/h">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm w-100" wire:click="removeSpec({{ $i }})">
                            <i class="las la-trash"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="las la-tachometer-alt fs-1 d-block mb-2"></i>
                    Belum ada spesifikasi. Klik "Tambah Spesifikasi" untuk mulai.
                </div>
                @endforelse
            </div>
        </div>
        @endif

        {{-- ══════════════════════════════════════════════════ --}}
        {{-- TAB 4: SECTIONS --}}
        {{-- ══════════════════════════════════════════════════ --}}
        @if($activeTab === 'sections')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Konten Section Bergambar</h3>
                <div class="card-options">
                    <button type="button" class="btn btn-sm btn-primary" wire:click="addSection">
                        <i class="las la-plus me-1"></i> Tambah Section
                    </button>
                </div>
            </div>
            <div class="card-body">
                @forelse($sections as $i => $sec)
                <div class="card card-sm mb-3" style="border:1px solid #dee2e6;">
                    <div class="card-header py-2">
                        <span class="fw-semibold text-muted">Section #{{ $i + 1 }}</span>
                        <div class="card-options">
                            <button type="button" class="btn btn-sm btn-outline-danger" wire:click="removeSection({{ $i }})">
                                <i class="las la-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Judul Section</label>
                                <input type="text" class="form-control" wire:model="sections.{{ $i }}.title" placeholder="Contoh: Optimized Dimensions">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Posisi Gambar</label>
                                <select class="form-select" wire:model="sections.{{ $i }}.image_position">
                                    <option value="left">Gambar di Kiri</option>
                                    <option value="right">Gambar di Kanan</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" rows="3" wire:model="sections.{{ $i }}.description" placeholder="Deskripsi section ini..."></textarea>
                            </div>
                            <div class="col-md-6" wire:key="section-img-{{ $i }}-{{ count($sections) }}">
                                <label class="form-label">Gambar Section</label>
                                
                                {{-- Preview Existing --}}
                                @if(!empty($sec['existing_image']))
                                    <div class="mb-2">
                                        <img src="{{ $sec['existing_image'] }}" style="max-height:100px; border-radius:6px; border:1px solid #ddd;">
                                        <small class="text-muted d-block">Gambar saat ini.</small>
                                    </div>
                                @endif

                                {{-- Preview New Upload --}}
                                @if(isset($sectionImages[$i]) && $sectionImages[$i] instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                    <div class="mb-2">
                                        <img src="{{ $sectionImages[$i]->temporaryUrl() }}" style="max-height:100px; border-radius:6px; border:2px solid var(--tblr-primary);">
                                        <small class="text-primary d-block">Preview upload baru</small>
                                    </div>
                                @endif

                                <input type="file" class="form-control @error('sectionImages.' . $i) is-invalid @enderror" 
                                    wire:model="sectionImages.{{ $i }}" 
                                    accept="image/*">
                                <small class="text-muted">Maks 2MB. Ganti untuk memperbarui.</small>
                                @error('sectionImages.' . $i) <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="las la-layer-group fs-1 d-block mb-2"></i>
                    Belum ada section. Klik "Tambah Section" untuk mulai.
                </div>
                @endforelse
            </div>
        </div>
        @endif

        {{-- ══════════════════════════════════════════════════ --}}
        {{-- TAB 5: PACKAGES --}}
        {{-- ══════════════════════════════════════════════════ --}}
        @if($activeTab === 'packages')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Paket Aksesori / Isi Paket</h3>
                <div class="card-options">
                    <button type="button" class="btn btn-sm btn-primary" wire:click="addPackage">
                        <i class="las la-plus me-1"></i> Tambah Paket
                    </button>
                </div>
            </div>
            <div class="card-body">
                @forelse($packages as $pIdx => $pkg)
                <div class="card card-sm mb-3" style="border:1px solid #dee2e6;">
                    <div class="card-header py-2">
                        <div class="flex-grow-1">
                            <input type="text" class="form-control form-control-sm" wire:model="packages.{{ $pIdx }}.title"
                                placeholder="Nama Paket, contoh: Paket Standar">
                        </div>
                        <div class="card-options ms-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" wire:click="removePackage({{ $pIdx }})">
                                <i class="las la-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-semibold">Isi Paket (bullet point)</label>
                        @foreach($pkg['items'] as $iIdx => $item)
                        <div class="d-flex gap-2 mb-2">
                            <input type="text" class="form-control form-control-sm"
                                wire:model="packages.{{ $pIdx }}.items.{{ $iIdx }}"
                                placeholder="Contoh: 1x Remote Control">
                            <button type="button" class="btn btn-sm btn-outline-danger" wire:click="removePackageItem({{ $pIdx }}, {{ $iIdx }})">
                                <i class="las la-times"></i>
                            </button>
                        </div>
                        @endforeach
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-1" wire:click="addPackageItem({{ $pIdx }})">
                            <i class="las la-plus me-1"></i> Tambah Item
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="las la-box fs-1 d-block mb-2"></i>
                    Belum ada paket aksesori. Klik "Tambah Paket" untuk mulai.
                </div>
                @endforelse
            </div>
        </div>
        @endif

        {{-- Footer: Save Button --}}
        <div class="card">
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">
                        <i class="las la-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading class="spinner-border spinner-border-sm me-2" role="status"></span>
                        <i wire:loading.remove class="las la-save me-1"></i>
                        Simpan Produk
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
