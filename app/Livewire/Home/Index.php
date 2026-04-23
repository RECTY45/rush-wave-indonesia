<?php

namespace App\Livewire\Home;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\StoreInfo;
use App\Models\ActivityLog;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $stats = [
            'total_categories' => Category::count(),
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'total_contacts' => StoreInfo::count(),
        ];

        $activities = ActivityLog::with('user')->latest()->take(10)->get();

        return view('livewire.home.index', [
            'stats' => $stats,
            'activities' => $activities,
        ]);
    }
}
