<?php

namespace App\Livewire\Landing;
use App\Models\StoreInfo;
use App\Models\Product;
use Livewire\Component;

class Checkout extends Component
{
    
    public int $qty = 1;
    public string $productName = 'RUSH WAVE BOAT V1';
    public string $productSlug = 'boat-v1';
    public string $productImage = '';
    public string $Qris = '';
    public string $categoryName = '';
    public int $unitPrice = 85000000;
    
    public function mount()
    {
        $this->qty = max(1, (int) request()->get('qty', 1));

        $slug = request()->get('product', 'boat-v1');
        $product = Product::with('category')->where('slug', $slug)->first();

        if ($product) {
            $this->productName  = $product->name;
            $this->unitPrice    = (int) $product->price;
            $this->productSlug  = $product->slug;
            $this->productImage = $product->image_url;
            $this->categoryName = $product->category->name ?? 'Premium Edition';
            
        } else {
            // Fallback
            $this->productImage = asset('assets/images/landing/boat-v1.png');
            $this->categoryName = 'Standard Edition';
        }
          $qrisImage = StoreInfo::first();

        if ($qrisImage && $qrisImage->qris_image) {
            $this->Qris = asset('storage/' . $qrisImage->qris_image);
        } else {
            $this->Qris = asset('rushwave/default/not-found-photo.png');
        }
    }

    public function render()
    {
        return view('livewire.landing.checkout', [
            'total'          => $this->unitPrice * $this->qty,
            'formattedTotal' => 'Rp ' . number_format($this->unitPrice * $this->qty, 0, ',', '.'),
            'formattedUnit'  => 'Rp ' . number_format($this->unitPrice, 0, ',', '.'),
        ])->layout('layouts.checkout', [
            'title' => 'Checkout',
        ]);
    }
}
