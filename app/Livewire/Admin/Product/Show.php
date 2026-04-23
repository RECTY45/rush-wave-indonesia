<?php

namespace App\Livewire\Admin\Product;

use App\Models\Product;
use Livewire\Component;

class Show extends Component
{
    public $product;

    public function mount($id)
    {
        $this->product = Product::with('category')->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.admin.product.show');
    }
}
