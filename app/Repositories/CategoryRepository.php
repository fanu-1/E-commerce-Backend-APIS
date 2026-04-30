<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepoInterface;


class CategoryRepository implements CategoryRepoInterface
{
    public function getAllCategories()
    {
        return Category::all();
    }

    public function getCategoryById(int $id)
    {
        return Category::findOrFail($id);
    }

    public function createCategory(array $data)
    {
        return Category::create($data);
    }

    public function updateCategory(int $id, array $data)
    {
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function deleteCategory(int $id)
    {
        $category = Category::findOrFail($id);
        return $category->delete();
    }
}
