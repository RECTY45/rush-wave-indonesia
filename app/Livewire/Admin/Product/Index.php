<?php

namespace App\Livewire\Admin\Product;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $filters = [
        'search' => '',
        'category' => '',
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
        $product = Product::findOrFail($id);
        $product->update(['status' => !$product->status]);
        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil!',
            'detail' => 'Status produk berhasil diperbarui.'
        ]);
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil!',
            'detail' => 'Produk berhasil dihapus.'
        ]);
    }

    public function render()
    {
        $products = Product::query()
            ->with('category')
            ->when($this->filters['search'], function ($query) {
                $query->where('name', 'like', '%' . $this->filters['search'] . '%')
                    ->orWhere('slug', 'like', '%' . $this->filters['search'] . '%');
            })
            ->when($this->filters['category'], function ($query) {
                $query->where('category_id', $this->filters['category']);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.product.index', [
            'products' => $products,
            'categories' => \App\Models\Category::all(),
        ]);
    }
}
