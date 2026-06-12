<?php

namespace App\Livewire\Master;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\RawMaterial;
use App\Models\Recipe;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Exception;

class Products extends Component
{
    public string $activeTab = 'produk'; // 'produk', 'kategori'
    
    // Search
    public string $searchProduct = '';
    public string $searchCategory = '';

    // Modals states
    public bool $productModalOpen = false;
    public bool $categoryModalOpen = false;
    public bool $recipeModalOpen = false;

    // Product Form Fields
    public ?int $productId = null;
    public string $kode_produk = '';
    public string $nama_produk = '';
    public ?int $category_id = null;
    public float $berat = 0;
    public float $harga_jual = 0;
    public string $deskripsi = '';
    public string $status = 'aktif';

    // Category Form Fields
    public ?int $categoryId = null;
    public string $nama_kategori = '';
    public string $cat_deskripsi = '';

    // Recipe Management
    public ?Product $selectedProductForRecipe = null;
    public ?int $raw_material_id = null;
    public float $recipe_jumlah = 0;
    public string $recipe_satuan = '';

    protected function rules(): array
    {
        if ($this->activeTab === 'produk') {
            return [
                'kode_produk' => 'required|string|unique:products,kode_produk,' . ($this->productId ?? 'NULL') . ',id',
                'nama_produk' => 'required|string|min:3',
                'category_id' => 'required|exists:categories,id',
                'berat' => 'required|numeric|min:0.1',
                'harga_jual' => 'required|numeric|min:0',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,non-aktif',
            ];
        } else {
            return [
                'nama_kategori' => 'required|string|min:3|unique:categories,nama_kategori,' . ($this->categoryId ?? 'NULL') . ',id',
                'cat_deskripsi' => 'nullable|string',
            ];
        }
    }

    public function mount()
    {
        // Require manager or admin
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'manager_produksi'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    // --- Product CRUD ---

    public function openProductModal(?int $id = null)
    {
        $this->resetProductForm();
        $this->productId = $id;

        if ($id) {
            $product = Product::findOrFail($id);
            $this->kode_produk = $product->kode_produk;
            $this->nama_produk = $product->nama_produk;
            $this->category_id = $product->category_id;
            $this->berat = (float) $product->berat;
            $this->harga_jual = (float) $product->harga_jual;
            $this->deskripsi = $product->deskripsi ?? '';
            $this->status = $product->status;
        } else {
            // Auto-generate code
            $this->kode_produk = 'PROD-' . strtoupper(uniqid());
        }

        $this->productModalOpen = true;
    }

    public function resetProductForm()
    {
        $this->productId = null;
        $this->kode_produk = '';
        $this->nama_produk = '';
        $this->category_id = Category::first()?->id;
        $this->berat = 0;
        $this->harga_jual = 0;
        $this->deskripsi = '';
        $this->status = 'aktif';
        $this->resetErrorBag();
    }

    public function saveProduct()
    {
        $this->authorizeAccess();
        $this->validate();

        $data = [
            'kode_produk' => $this->kode_produk,
            'nama_produk' => $this->nama_produk,
            'category_id' => $this->category_id,
            'berat' => $this->berat,
            'harga_jual' => $this->harga_jual,
            'deskripsi' => $this->deskripsi,
            'status' => $this->status,
        ];

        if ($this->productId) {
            Product::find($this->productId)->update($data);
            $this->dispatch('swal', message: 'Produk berhasil diperbarui.', type: 'success');
        } else {
            Product::create($data);
            $this->dispatch('swal', message: 'Produk berhasil ditambahkan.', type: 'success');
        }

        $this->productModalOpen = false;
    }

    public function deleteProduct(int $id)
    {
        $this->authorizeAccess();
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            $this->dispatch('swal', message: 'Produk berhasil dihapus.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menghapus produk. Produk ini kemungkinan sedang digunakan dalam proses produksi.', type: 'danger');
        }
    }

    // --- Category CRUD ---

    public function openCategoryModal(?int $id = null)
    {
        $this->resetCategoryForm();
        $this->categoryId = $id;

        if ($id) {
            $category = Category::findOrFail($id);
            $this->nama_kategori = $category->nama_kategori;
            $this->cat_deskripsi = $category->deskripsi ?? '';
        }

        $this->categoryModalOpen = true;
    }

    public function resetCategoryForm()
    {
        $this->categoryId = null;
        $this->nama_kategori = '';
        $this->cat_deskripsi = '';
        $this->resetErrorBag();
    }

    public function saveCategory()
    {
        $this->authorizeAccess();
        $this->validate();

        $data = [
            'nama_kategori' => $this->nama_kategori,
            'deskripsi' => $this->cat_deskripsi,
        ];

        if ($this->categoryId) {
            Category::find($this->categoryId)->update($data);
            $this->dispatch('swal', message: 'Kategori berhasil diperbarui.', type: 'success');
        } else {
            Category::create($data);
            $this->dispatch('swal', message: 'Kategori berhasil ditambahkan.', type: 'success');
        }

        $this->categoryModalOpen = false;
    }

    public function deleteCategory(int $id)
    {
        $this->authorizeAccess();
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            $this->dispatch('swal', message: 'Kategori berhasil dihapus.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menghapus kategori. Kategori ini sedang terhubung dengan produk.', type: 'danger');
        }
    }

    // --- Recipe Formula Management ---

    public function openRecipeModal(int $productId)
    {
        $this->selectedProductForRecipe = Product::with('recipes.rawMaterial')->findOrFail($productId);
        $this->raw_material_id = RawMaterial::first()?->id;
        $this->recipe_jumlah = 0;
        $this->updateRecipeSatuan();
        $this->recipeModalOpen = true;
    }

    public function updateRecipeSatuan()
    {
        if ($this->raw_material_id) {
            $material = RawMaterial::find($this->raw_material_id);
            $this->recipe_satuan = $material ? $material->satuan : '';
        }
    }

    public function addRecipeItem()
    {
        $this->authorizeAccess();
        
        $this->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'recipe_jumlah' => 'required|numeric|min:0.0001',
        ]);

        try {
            // Check if already exists in recipe
            $exists = Recipe::where('product_id', $this->selectedProductForRecipe->id)
                ->where('raw_material_id', $this->raw_material_id)
                ->exists();

            if ($exists) {
                $this->dispatch('swal', message: 'Bahan baku sudah ada dalam resep produk ini.', type: 'warning');
                return;
            }

            Recipe::create([
                'product_id' => $this->selectedProductForRecipe->id,
                'raw_material_id' => $this->raw_material_id,
                'jumlah' => $this->recipe_jumlah,
                'satuan' => $this->recipe_satuan,
            ]);

            // Refresh recipe list
            $this->selectedProductForRecipe->load('recipes.rawMaterial');
            $this->recipe_jumlah = 0;
            $this->dispatch('swal', message: 'Bahan berhasil ditambahkan ke resep.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menambahkan bahan.', type: 'danger');
        }
    }

    public function removeRecipeItem(int $recipeId)
    {
        $this->authorizeAccess();
        $recipe = Recipe::findOrFail($recipeId);
        $recipe->delete();
        $this->selectedProductForRecipe->load('recipes.rawMaterial');
        $this->dispatch('swal', message: 'Bahan dihapus dari resep.', type: 'success');
    }

    public function render()
    {
        $products = Product::with('category')
            ->where(function ($query) {
                $query->where('nama_produk', 'like', '%' . $this->searchProduct . '%')
                      ->orWhere('kode_produk', 'like', '%' . $this->searchProduct . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        $categories = Category::where('nama_kategori', 'like', '%' . $this->searchCategory . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        $rawMaterials = RawMaterial::orderBy('nama_bahan', 'asc')->get();

        return view('livewire.master.products', [
            'products' => $products,
            'categories' => $categories,
            'rawMaterials' => $rawMaterials,
        ]);
    }
}
