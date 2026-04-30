<?php

namespace App\Http\Controllers\Admin;

use App\Classes\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryCreateRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $categories = $this->categoryService->getAllCategories();
        return ApiResponse::success($categories);
    }
    public function show($id)
    {
        $categories = $this->categoryService->getCategoryById($id);
        if (!$categories) {
            return ApiResponse::error('Category not found', 404);
        }
        return ApiResponse::success($categories);
    }
    public function store(CategoryCreateRequest $request)
    {
        $data = $request->validated();
        $category = $this->categoryService->createCategory($data);
        return ApiResponse::success($category, 'Category created successfully', 201);
    }
    public function update(CategoryUpdateRequest $request, $id)
    {
        $data = $request->validated();
        $category = $this->categoryService->updateCategory($id, $data);
        if (!$category) {
            return ApiResponse::error('Category not found', 404);
        }
        return ApiResponse::success($category, 'Category updated successfully');
    }
    public function destroy($id)
    {
        $deleted = $this->categoryService->deleteCategory($id);
        if (!$deleted) {
            return ApiResponse::error('Category not found', 404);
        }
        return ApiResponse::success(null, 'Category deleted successfully');
    }
}
