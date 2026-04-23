<?php

namespace App\Livewire\Landing;

use App\Models\Category;
use App\Models\Product as ProductModel;
use Livewire\Component;
use Livewire\WithPagination;

class Product extends Component
{
    use WithPagination;

    public $activeCategory = '';
    public $search = '';

    protected $queryString = [
        'activeCategory' => ['except' => ''],
        'search'         => ['except' => ''],
    ];

    public function setCategory($slug)
    {
        $this->activeCategory = $slug;
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::where('status', true)->orderBy('sort_order')->get();

        $products = ProductModel::with('category')
            ->where('status', true)
            ->when($this->activeCategory, function ($q) {
                $q->whereHas('category', fn($q2) => $q2->where('slug', $this->activeCategory));
            })
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.landing.product', compact('categories', 'products'))
            ->layout('layouts.landing-page', [
                'title'     => 'Semua Produk',
                'pageTitle' => 'Koleksi Kami',
            ]);
    }
}
