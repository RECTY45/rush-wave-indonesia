<?php

namespace App\Livewire\Landing;

use App\Models\Category;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $categories = Category::with(['products' => function($q) {
            $q->where('status', true)->orderBy('sort_order');
        }])
        ->where('status', true)
        ->orderBy('sort_order')
        ->get();

        return view('livewire.landing.index', [
            'categories' => $categories
        ])
            ->layout('layouts.landing-page', [
                'title' => 'Ride the Future',
                'pageTitle' => 'Beranda',
            ]);
    }
}
