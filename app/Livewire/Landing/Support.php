<?php

namespace App\Livewire\Landing;

use Livewire\Component;

class Support extends Component
{
    public function render()
    {
        return view('livewire.landing.support', [
            'store' => \App\Models\StoreInfo::first(),
        ])
            ->layout('layouts.landing-page', [
                'title' => 'Pusat Dukungan',
                'pageTitle' => 'Dukungan',
            ]);
    }
}
