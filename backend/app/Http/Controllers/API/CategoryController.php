<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\SubcategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\SubcategoryResource;
use App\Models\Category;
use App\Models\Subcategory;
use App\Services\AuditLogger;
use App\Services\ServiceCatalog\CategoryManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryManager $manager,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function index(Request $request)
    {
        $categories = $this->manager->listCategories($request->all());

    return CategoryResource::collection($categories);
  }

  public function publicIndex()
  {
    $categories = Category::query()
      ->where('active', true)
      ->withCount('services')
      ->orderBy('name')
      ->get();

    return CategoryResource::collection($categories);
  }

    public function store(CategoryRequest $request): CategoryResource
    {
        $category = $this->manager->createCategory($request->validated());

        $this->auditLogger->log(
            module: 'Categorías',
            action: 'Crear',
            user: $request->user(),
            model: $category,
        );

        return new CategoryResource($category);
    }

    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category->load('subcategories'));
    }

    public function update(CategoryRequest $request, Category $category): CategoryResource
    {
        $category = $this->manager->updateCategory($category, $request->validated());

        $this->auditLogger->log(
            module: 'Categorías',
            action: 'Actualizar',
            user: $request->user(),
            model: $category,
        );

        return new CategoryResource($category);
    }

    public function destroy(Request $request, Category $category): JsonResponse
    {
        $this->manager->deleteCategory($category);

        $this->auditLogger->log(
            module: 'Categorías',
            action: 'Eliminar',
            user: $request->user(),
            model: $category,
        );

        return response()->json([], 204);
    }

    public function subcategories(Category $category)
    {
        return SubcategoryResource::collection($category->subcategories()->get());
    }

    public function storeSubcategory(SubcategoryRequest $request, Category $category): SubcategoryResource
    {
        $request->merge(['category_id' => $category->id]);
        $subcategory = $this->manager->upsertSubcategory($category, $request->validated());

        $this->auditLogger->log(
            module: 'Subcategorías',
            action: 'Crear',
            user: $request->user(),
            model: $subcategory,
        );

        return new SubcategoryResource($subcategory);
    }

    public function updateSubcategory(SubcategoryRequest $request, Category $category, Subcategory $subcategory): SubcategoryResource
    {
        $this->ensureRelationship($category, $subcategory);
        $request->merge(['category_id' => $category->id]);
        $subcategory = $this->manager->upsertSubcategory($category, $request->validated(), $subcategory);

        $this->auditLogger->log(
            module: 'Subcategorías',
            action: 'Actualizar',
            user: $request->user(),
            model: $subcategory,
        );

        return new SubcategoryResource($subcategory);
    }

    public function destroySubcategory(Request $request, Subcategory $subcategory): JsonResponse
    {
        $this->manager->deleteSubcategory($subcategory);

        $this->auditLogger->log(
            module: 'Subcategorías',
            action: 'Eliminar',
            user: $request->user(),
            model: $subcategory,
        );

        return response()->json([], 204);
    }

    private function ensureRelationship(Category $category, Subcategory $subcategory): void
    {
        abort_if($subcategory->category_id !== $category->id, 404);
    }
}
