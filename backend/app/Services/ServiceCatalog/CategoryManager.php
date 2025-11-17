<?php

namespace App\Services\ServiceCatalog;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryManager
{
    public function listCategories(array $filters = []): LengthAwarePaginator
    {
        return Category::query()
            ->when(isset($filters['active']), fn ($query) => $query->where('active', $filters['active']))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->withCount('services')
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function createCategory(array $data): Category
    {
        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($data);

        return $category;
    }

    public function deleteCategory(Category $category): void
    {
        $category->delete();
    }

    public function listSubcategories(Category $category): Collection
    {
        return $category->subcategories()->orderBy('name')->get();
    }

    public function upsertSubcategory(Category $category, array $data, ?Subcategory $subcategory = null): Subcategory
    {
        $payload = array_merge($data, ['category_id' => $category->id]);

        if ($subcategory) {
            $subcategory->update($payload);
            return $subcategory;
        }

        return Subcategory::create($payload);
    }

    public function deleteSubcategory(Subcategory $subcategory): void
    {
        $subcategory->delete();
    }
}
