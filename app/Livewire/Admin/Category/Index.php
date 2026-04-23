<?php

namespace App\Livewire\Admin\Category;

use App\Models\Category;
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
        $user = Category::findOrFail($id);
        $user->update(['status' => !$user->status]);
        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil!',
            'detail' => 'Status kategori berhasil diperbarui.'
        ]);
    }

    public function delete($id)
    {
        $user = Category::findOrFail($id);
        $user->delete();
        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil!',
            'detail' => 'Kategori berhasil dihapus.'
        ]);
    }

    public function render()
    {
        $categories = Category::query()
            ->when($this->filters['search'], function ($query) {
                $query->where('name', 'like', '%' . $this->filters['search'] . '%')
                    ->orWhere('slug', 'like', '%' . $this->filters['search'] . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.category.index', [
            'categories' => $categories,
        ]);
    }
}
