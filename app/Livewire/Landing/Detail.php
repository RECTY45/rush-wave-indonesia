<?php

namespace App\Livewire\Landing;

use App\Models\Product;
use App\Models\StoreInfo;
use Livewire\Component;

class Detail extends Component
{
    public $slug;
    public $product;
    public $mainImage;
    public $qty = 1;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->product = Product::with(['category', 'images', 'specs', 'sections', 'packages.items'])
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        // Set main image: first gallery image or thumbnail
        if ($this->product->images->count() > 0) {
            $this->mainImage = url('storage/' . $this->product->images->first()->image);
        } elseif ($this->product->image) {
            $this->mainImage = url('storage/' . $this->product->image);
        } else {
            $this->mainImage = asset('assets/images/landing/boat-v1.png');
        }
    }

    public function selectImage($url)
    {
        $this->mainImage = $url;
    }

    public function incrementQty()
    {
        $this->qty++;
    }

    public function decrementQty()
    {
        if ($this->qty > 1) $this->qty--;
    }

    public function render()
    {
        $store = StoreInfo::first();

        // Build all gallery thumbnails: product images + main thumbnail if not already in images
        $gallery = collect();
        if ($this->product->image) {
            $gallery->push(['src' => url('storage/' . $this->product->image), 'alt' => $this->product->name]);
        }
        foreach ($this->product->images as $img) {
            $gallery->push(['src' => url('storage/' . $img->image), 'alt' => $this->product->name]);
        }
        // Remove duplicates
        $gallery = $gallery->unique('src')->values();

        // Fallback if no images
        if ($gallery->isEmpty()) {
            $gallery->push(['src' => asset('assets/images/landing/boat-v1.png'), 'alt' => $this->product->name]);
        }

        return view('livewire.landing.detail', [
            'product' => $this->product,
            'store'   => $store,
            'gallery' => $gallery,
        ])->layout('layouts.landing-page', [
            'title' => $this->product->name . ' — Rush Wave Indonesia',
        ]);
    }
}
