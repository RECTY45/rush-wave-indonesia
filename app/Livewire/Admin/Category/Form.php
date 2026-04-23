<?php

namespace App\Livewire\Admin\Category;

use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Form extends Component
{
    public $category;
    public $isEdit = false;

    public $name;
    public $slug;
    public $status = true;
    public $sort_order = 0;

    public function mount($id = null)
    {
        if ($id) {
            $this->isEdit = true;
            $this->category = Category::findOrFail($id);
            $this->name       = $this->category->name;
            $this->slug       = $this->category->slug;
            $this->status     = (bool) $this->category->status;
            $this->sort_order = $this->category->sort_order ?? 0;
        }
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($this->category->id ?? null)],
            'status'     => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];

        $this->validate($rules);

        $data = [
            'name'       => $this->name,
            'slug'       => $this->slug,
            'status'     => $this->status,
            'sort_order' => $this->sort_order ?? 0,
        ];

        if ($this->isEdit) {
            $this->category->update($data);
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Kategori berhasil diperbarui.'
            ]);
        } else {
            Category::create($data);
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Kategori berhasil ditambahkan.'
            ]);
        }

        return redirect()->route('admin.category.index');
    }

    public function render()
    {
        return view('livewire.admin.category.form');
    }
}
