<?php

namespace App\Livewire\Admin\Product;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductPackage;
use App\Models\ProductPackageItem;
use App\Models\ProductSection;
use App\Models\ProductSpec;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public $product;
    public $isEdit = false;
    public $activeTab = 'info';

    // Tab 1: Info Dasar
    public $category_id;
    public $name;
    public $slug;
    public $sku;
    public $price;
    public $stock = 0;
    public $rating = 5.0;
    public $sort_order = 0;
    public $short_description;
    public $description;
    public $image;
    public $imageUrl;
    public $status = true;

    // Tab 2: Gallery
    public $gallery = [];   // new images to upload
    public $existingImages = [];

    // Tab 3: Specs
    public $specs = [];     // [['label'=>'', 'value'=>'', 'unit'=>'']]

    // Tab 4: Sections
    public $sections = [];  // [['title'=>'', 'description'=>'', 'image'=>null, 'image_position'=>'left']]
    public $sectionImages = []; // temp upload holders

    // Tab 5: Packages
    public $packages = [];  // [['title'=>'', 'items'=>['item1','item2']]]

    public function mount($id = null)
    {
        if ($id) {
            $this->isEdit   = true;
            $this->product  = Product::with(['images', 'specs', 'sections', 'packages.items'])->findOrFail($id);

            $this->category_id       = $this->product->category_id;
            $this->name              = $this->product->name;
            $this->slug              = $this->product->slug;
            $this->sku               = $this->product->sku;
            $this->price             = $this->product->price;
            $this->stock             = $this->product->stock;
            $this->rating            = $this->product->rating;
            $this->sort_order        = $this->product->sort_order;
            $this->short_description = $this->product->short_description;
            $this->description       = $this->product->description;
            $this->imageUrl          = $this->product->image ? url('storage/' . $this->product->image) : null;
            $this->status            = (bool) $this->product->status;

            $this->existingImages = $this->product->images->map(fn($i) => ['id' => $i->id, 'url' => url('storage/' . $i->image)])->toArray();

            $this->specs = $this->product->specs->map(fn($s) => ['id' => $s->id, 'label' => $s->label, 'value' => $s->value, 'unit' => $s->unit])->toArray();

            $this->sections = $this->product->sections->map(fn($s) => [
                'id'                  => $s->id,
                'title'               => $s->title,
                'description'         => $s->description,
                'image_position'      => $s->image_position,
                'existing_image'      => $s->image ? url('storage/' . $s->image) : null,
                'existing_image_path' => $s->image, // raw DB path for re-saving
            ])->toArray();

            $this->packages = $this->product->packages->map(fn($p) => [
                'id'    => $p->id,
                'title' => $p->title,
                'items' => $p->items->pluck('item')->toArray(),
            ])->toArray();
        }
    }

    public function updatedName($value)
    {
        if (!$this->isEdit) {
            $this->slug = Str::slug($value);
        }
    }

    // ── Specs ──────────────────────────────────────────────────────────────
    public function addSpec()
    {
        $this->specs[] = ['id' => null, 'label' => '', 'value' => '', 'unit' => ''];
    }

    public function removeSpec($index)
    {
        if (isset($this->specs[$index]['id']) && $this->specs[$index]['id']) {
            ProductSpec::destroy($this->specs[$index]['id']);
        }
        array_splice($this->specs, $index, 1);
    }

    // ── Sections ───────────────────────────────────────────────────────────
    public function addSection()
    {
        $this->sections[] = [
            'id'                  => null,
            'title'               => '',
            'description'         => '',
            'image_position'      => 'left',
            'existing_image'      => null,
            'existing_image_path' => null,
        ];
    }

    public function removeSection($index)
    {
        if (isset($this->sections[$index]['id']) && $this->sections[$index]['id']) {
            $section = ProductSection::find($this->sections[$index]['id']);
            if ($section) {
                if ($section->image) Storage::disk('public')->delete($section->image);
                $section->delete();
            }
        }
        array_splice($this->sections, $index, 1);
        array_splice($this->sectionImages, $index, 1);
    }

    // ── Packages ───────────────────────────────────────────────────────────
    public function addPackage()
    {
        $this->packages[] = ['id' => null, 'title' => '', 'items' => ['']];
    }

    public function removePackage($pIndex)
    {
        if (isset($this->packages[$pIndex]['id']) && $this->packages[$pIndex]['id']) {
            ProductPackage::destroy($this->packages[$pIndex]['id']);
        }
        array_splice($this->packages, $pIndex, 1);
    }

    public function addPackageItem($pIndex)
    {
        $this->packages[$pIndex]['items'][] = '';
    }

    public function removePackageItem($pIndex, $iIndex)
    {
        array_splice($this->packages[$pIndex]['items'], $iIndex, 1);
    }

    // ── Gallery ────────────────────────────────────────────────────────────
    public function removeExistingImage($index)
    {
        $img = $this->existingImages[$index];
        ProductImage::destroy($img['id']);
        array_splice($this->existingImages, $index, 1);
    }

    // ── Save ───────────────────────────────────────────────────────────────
    public function save()
    {
        $this->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:255',
            'slug'              => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($this->product->id ?? null)],
            'price'             => 'required|numeric|min:0',
            'stock'             => 'required|integer|min:0',
            'rating'            => 'nullable|numeric|min:0|max:5',
            'sort_order'        => 'nullable|integer|min:0',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|max:2048',
            'status'            => 'required|boolean',
            'gallery.*'         => 'nullable|image|max:2048',
            'sectionImages.*'   => 'nullable|image|max:2048',
        ]);

        $data = [
            'category_id'       => $this->category_id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'sku'               => $this->sku,
            'price'             => $this->price,
            'stock'             => $this->stock,
            'rating'            => $this->rating ?? 5.0,
            'sort_order'        => $this->sort_order ?? 0,
            'short_description' => $this->short_description,
            'description'       => $this->description,
            'status'            => $this->status,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        if ($this->isEdit) {
            $this->product->update($data);
        } else {
            $this->product = Product::create($data);
        }

        // Save gallery
        foreach ($this->gallery as $i => $img) {
            if ($img) {
                ProductImage::create([
                    'product_id' => $this->product->id,
                    'image'      => $img->store('products/gallery', 'public'),
                    'sort_order' => $i,
                ]);
            }
        }

        // Save specs
        ProductSpec::where('product_id', $this->product->id)->delete();
        foreach ($this->specs as $i => $spec) {
            if (!empty($spec['label'])) {
                ProductSpec::create([
                    'product_id' => $this->product->id,
                    'label'      => $spec['label'],
                    'value'      => $spec['value'],
                    'unit'       => $spec['unit'] ?? '',
                    'sort_order' => $i,
                ]);
            }
        }

        // Save sections — images come from $this->sectionImages[$i], not from sections array
        ProductSection::where('product_id', $this->product->id)->delete();
        foreach ($this->sections as $i => $sec) {
            if (!empty($sec['title'])) {
                $sectionData = [
                    'product_id'     => $this->product->id,
                    'title'          => $sec['title'],
                    'description'    => $sec['description'] ?? '',
                    'image_position' => $sec['image_position'] ?? 'left',
                    'sort_order'     => $i,
                ];
                // Use newly uploaded image if provided, otherwise keep existing path
                if (!empty($this->sectionImages[$i])) {
                    $sectionData['image'] = $this->sectionImages[$i]->store('products/sections', 'public');
                } else {
                    $sectionData['image'] = $sec['existing_image_path'] ?? null;
                }
                ProductSection::create($sectionData);
            }
        }

        // Save packages
        ProductPackage::where('product_id', $this->product->id)->delete();
        foreach ($this->packages as $i => $pkg) {
            if (!empty($pkg['title'])) {
                $package = ProductPackage::create([
                    'product_id' => $this->product->id,
                    'title'      => $pkg['title'],
                    'sort_order' => $i,
                ]);
                foreach ($pkg['items'] as $j => $item) {
                    if (!empty(trim($item))) {
                        ProductPackageItem::create([
                            'package_id' => $package->id,
                            'item'       => trim($item),
                            'sort_order' => $j,
                        ]);
                    }
                }
            }
        }

        session()->flash('alert', [
            'type'    => 'success',
            'message' => 'Berhasil!',
            'detail'  => $this->isEdit ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.',
        ]);

        return redirect()->route('admin.product.index');
    }

    public function render()
    {
        return view('livewire.admin.product.form', [
            'categories' => Category::where('status', true)->orderBy('sort_order')->get(),
        ]);
    }
}
