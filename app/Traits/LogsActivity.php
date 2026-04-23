<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        foreach (static::getRecordEvents() as $event) {
            static::$event(function ($model) use ($event) {
                $model->logActivity($event);
            });
        }
    }

    protected static function getRecordEvents()
    {
        return ['created', 'updated', 'deleted'];
    }

    public function logActivity($event)
    {
        $description = $this->getActivityDescription($event);
        $modelNames = [
            'User' => 'Pengguna',
            'Category' => 'Kategori',
            'Product' => 'Produk',
            'StoreInfo' => 'Informasi Toko',
        ];

        $className = class_basename($this);
        $translatedName = $modelNames[$className] ?? $className;

        $eventNames = [
            'created' => 'Tambah',
            'updated' => 'Perbarui',
            'deleted' => 'Hapus',
        ];
        $translatedEvent = $eventNames[$event] ?? ucfirst($event);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $translatedEvent . ' ' . $translatedName,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    protected function getActivityDescription($event)
    {
        $name = $this->name ?? $this->username ?? $this->id;
        $className = class_basename($this);
        $modelNames = [
            'User' => 'Pengguna',
            'Category' => 'Kategori',
            'Product' => 'Produk',
            'StoreInfo' => 'Informasi Toko',
        ];
        $translatedClassName = $modelNames[$className] ?? $className;

        $verbs = [
            'created' => 'menambahkan',
            'updated' => 'memperbarui',
            'deleted' => 'menghapus',
        ];
        $verb = $verbs[$event] ?? $event;

        return "Pengguna " . (auth()->user()->username ?? 'Sistem') . " {$verb} {$translatedClassName}: {$name}";
    }
}
