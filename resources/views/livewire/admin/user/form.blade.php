<div>
    <x-slot name="title">{{ $isEdit ? 'Sunting Pengguna' : 'Tambah Pengguna' }}</x-slot>
    <x-slot name="pagePretitle">Master Data</x-slot>
    <x-slot name="pageTitle">{{ $isEdit ? 'Sunting Pengguna' : 'Tambah Pengguna' }}</x-slot>

    <div class="row row-cards">
        <div class="col-12">
            <form class="card" wire:submit.prevent="save">
                <div class="card-header">
                    <h3 class="card-title">Form Data Pengguna</h3>
                </div>
                <div class="card-body">
                    <x-alert />
                    <div class="row row-cards">
                        <div class="col-md-6">
                            <x-form.input wire:model="name" name="name" label="Nama Lengkap" placeholder="Masukkan nama lengkap" required />
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="username" name="username" label="Username" placeholder="Masukkan username" required />
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="email" name="email" label="Email" placeholder="Masukkan email" type="email" required />
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Role</label>
                                <select class="form-select @error('role') is-invalid @enderror" wire:model="role">
                                    <option value="">Pilih Role</option>
                                    <option value="admin">Admin</option>
                                    <option value="staff">Staff</option>
                                    <option value="user">User</option>
                                    <option value="superadmin">Superadmin</option>
                                    <option value="developer">Developer</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="password" name="password" label="Password" type="password" placeholder="******" :optional="$isEdit ? 'Kosongkan jika tidak ingin mengubah' : ''" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input wire:model="password_confirmation" name="password_confirmation" label="Konfirmasi Password" type="password" placeholder="******" />
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Avatar</label>
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        @if ($avatar)
                                            <span class="avatar avatar-xl" style="background-image: url({{ $avatar->temporaryUrl() }})"></span>
                                        @elseif ($avatarUrl)
                                            <span class="avatar avatar-xl" style="background-image: url({{ $avatarUrl }})"></span>
                                        @else
                                            <span class="avatar avatar-xl"></span>
                                        @endif
                                    </div>
                                    <div class="col">
                                        <input type="file" class="form-control @error('avatar') is-invalid @enderror" wire:model="avatar">
                                        <small class="text-muted">Maksimal 1MB. Format: JPG, PNG, WEBP.</small>
                                        @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <label class="form-switch">
                                    <input class="form-check-input" type="checkbox" wire:model="status">
                                    <span class="form-check-label">{{ $status ? 'Aktif' : 'Nonaktif' }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <div class="d-flex">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary ms-auto">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
