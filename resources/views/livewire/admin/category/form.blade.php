<div>
    <x-slot name="title">{{ $isEdit ? 'Sunting Kategori' : 'Tambah Kategori' }}</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">{{ $isEdit ? 'Sunting Kategori' : 'Tambah Kategori' }}</x-slot>

    <div class="row row-cards">
        <div class="col-12">
            <form class="card" wire:submit.prevent="save">
                <div class="card-header">
                    <h3 class="card-title">Form Data Kategori</h3>
                </div>
                <div class="card-body">
                    <x-alert />
                    <div class="row row-cards">
                        <div class="col-md-12">
                            <x-form.input wire:model.live="name" name="name" label="Nama Kategori" placeholder="Masukkan nama kategori" required />
                        </div>
                        <div class="col-md-12">
                            <x-form.input wire:model="slug" name="slug" label="Slug" placeholder="Slug otomatis" readonly required />
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <label class="form-switch" style="display:flex; align-items:center; gap:10px; margin-top:6px;">
                                    <input class="form-check-input" type="checkbox" wire:model="status" style="width:2.5rem; height:1.25rem;">
                                    <span class="form-check-label fw-semibold">{{ $status ? 'Aktif' : 'Nonaktif' }}</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="sort_order" name="sort_order" label="Urutan Tampil" type="number" placeholder="0" />
                            <small class="text-muted">Angka lebih kecil tampil lebih awal di filter tab.</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <div class="d-flex">
                        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary ms-auto">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
