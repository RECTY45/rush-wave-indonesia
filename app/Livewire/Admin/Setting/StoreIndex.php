<?php

namespace App\Livewire\Admin\Setting;

use App\Models\StoreInfo;
use Livewire\Component;
use Livewire\WithFileUploads;

class StoreIndex extends Component
{
    use WithFileUploads;

    public $store;
    public $name;
    public $whatsapp;
    public $email;
    public $address;
    public $qris_image;
    public $qrisUrl;

    public function mount()
    {
        $this->store = StoreInfo::first() ?? new StoreInfo();
        $this->name = $this->store->name;
        $this->whatsapp = $this->store->whatsapp;
        $this->email = $this->store->email;
        $this->address = $this->store->address;
        $this->qrisUrl = $this->store->qris_image ? url('storage/' . $this->store->qris_image) : null;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'qris_image' => 'nullable|image|max:10240',
        ]);

        $data = [
            'name' => $this->name,
            'whatsapp' => $this->whatsapp,
            'email' => $this->email,
            'address' => $this->address,
        ];

        if ($this->qris_image) {
            $data['qris_image'] = $this->qris_image->store('qris', 'public');
        }

        if ($this->store->exists) {
            $this->store->update($data);
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Informasi toko berhasil diperbarui.'
            ]);
        } else {
            $this->store = StoreInfo::create($data);
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Informasi toko berhasil disimpan.'
            ]);
        }

        $this->qrisUrl = $this->store->qris_image ? url('storage/' . $this->store->qris_image) : null;
        $this->qris_image = null;
    }

    public function removeQRIS()
    {
        $this->store = StoreInfo::first();
        if ($this->store && $this->store->qris_image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($this->store->qris_image);
            $this->store->update(['qris_image' => null]);
            $this->store->refresh();
            
            $this->qrisUrl = null;
            $this->qris_image = null;
            
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Gambar QRIS berhasil dihapus.'
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.setting.store-index');
    }
}
