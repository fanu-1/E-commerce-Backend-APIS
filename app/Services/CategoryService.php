<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Storage;

class CategoryService
{


    public function __construct(protected CategoryRepository $categoryRepo)
    {
        $this->categoryRepo = $categoryRepo;
    }

    public function getAllCategories()
    {
        return $this->categoryRepo->getAllCategories();
    }

    public function getCategoryById(int $id)
    {
        return $this->categoryRepo->getCategoryById($id);
    }

    public function createCategory(array $data)
    {
        if (request()->hasFile('image')) {
            $data['image'] = request()->file('image')->store('categories', 'public');
        }
        return $this->categoryRepo->createCategory($data);
    }

    public function updateCategory(int $id, array $data)
    {
        $category = $this->categoryRepo->getCategoryById($id);

        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {

            // old image save
            $oldImage = $category->image;

            // upload new
            $data['image'] = $data['image']->store('categories', 'public');

            // update DB first
            $category = $this->categoryRepo->updateCategory($id, $data);

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return $category;
        }

        return $this->categoryRepo->updateCategory($id, $data);
    }

    public function deleteCategory(int $id)
    {
        return $this->categoryRepo->deleteCategory($id);
    }
}
