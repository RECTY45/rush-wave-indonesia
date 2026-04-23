<div>
    <x-slot name="title">Informasi Toko & QRIS</x-slot>
    <x-slot name="pagePretitle">Pengaturan</x-slot>
    <x-slot name="pageTitle">Informasi Toko & QRIS</x-slot>

    <div class="row row-cards">

        {{-- Left Column: Store Data --}}
        <div class="col-md-8">
            <form class="card" wire:submit.prevent="save">
                <div class="card-header">
                    <h3 class="card-title">Data Toko</h3>
                </div>
                <div class="card-body">
                    <x-alert />
                    <div class="row g-3">
                        <div class="col-12">
                            <x-form.input wire:model="name" name="name" label="Nama Toko" placeholder="Masukkan nama toko" required />
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="whatsapp" name="whatsapp" label="WhatsApp" placeholder="Contoh: 6285183840464" required />
                            <small class="text-muted">Format: 62xxx (tanpa +, spasi, atau strip)</small>
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="email" name="email" label="Email Toko" placeholder="Contoh: toko@email.com" type="email" required />
                        </div>
                        <div class="col-12">
                            <div class="mb-0">
                                <label class="form-label required">Alamat Lengkap</label>
                                <textarea class="form-control @error('address') is-invalid @enderror"
                                    wire:model="address" rows="4"
                                    placeholder="Masukkan alamat lengkap toko" required></textarea>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="las la-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Right Column: QRIS --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pembayaran QRIS</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Gambar QRIS</label>
                        <div class="text-center p-3 border rounded mb-3 bg-light" style="min-height: 160px; display:flex; align-items:center; justify-content:center;">
                            @if($qris_image)
                                <img src="{{ $qris_image->temporaryUrl() }}" class="img-fluid rounded" alt="Preview QRIS" style="max-height: 200px;">
                            @elseif($qrisUrl)
                                <img src="{{ $qrisUrl }}" class="img-fluid rounded" alt="QRIS Toko" style="max-height: 200px;">
                            @else
                                <div class="text-muted text-center">
                                    <i class="las la-qrcode fs-1 d-block mb-2"></i>
                                    <p class="mb-0">Belum ada gambar QRIS</p>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <input type="file" class="form-control @error('qris_image') is-invalid @enderror" wire:model="qris_image" accept="image/*">
                            <small class="text-muted">Gunakan gambar QRIS yang jelas. Maksimal 10MB.</small>
                            @error('qris_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary" wire:click="save" wire:loading.attr="disabled">
                                <span wire:loading wire:target="qris_image" class="spinner-border spinner-border-sm me-2" role="status"></span>
                                <i class="las la-upload me-1"></i>
                                {{ $qrisUrl ? 'Ganti Barcode' : 'Unggah Barcode' }}
                            </button>
                            @if($qrisUrl)
                                <button type="button" class="btn btn-outline-danger" wire:click="removeQRIS">
                                    <i class="las la-trash me-1"></i> Hapus QRIS
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
