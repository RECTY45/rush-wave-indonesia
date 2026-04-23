<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $filters = [
        'search' => '',
    ];

    protected $listeners = [
        'delete-record' => 'delete',
    ];

    protected $paginationTheme = 'bootstrap';

    public function updatedFilters()
    {
        $this->resetPage();
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => !$user->status]);
        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil!',
            'detail' => 'Status pengguna berhasil diperbarui.'
        ]);
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Gagal!',
                'detail' => 'Anda tidak dapat menghapus akun Anda sendiri.'
            ]);
            return;
        }

        $user->delete();
        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil!',
            'detail' => 'Pengguna berhasil dihapus.'
        ]);
    }

    public function render()
    {
        $users = User::query()
            ->when($this->filters['search'], function ($query) {
                $query->where('name', 'like', '%' . $this->filters['search'] . '%')
                    ->orWhere('username', 'like', '%' . $this->filters['search'] . '%')
                    ->orWhere('email', 'like', '%' . $this->filters['search'] . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.user.index', [
            'users' => $users,
        ]);
    }
}
