<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts()
    {
        return $this->productRepository->all();
    }

    public function getProductById(int $id)
    {
        return $this->productRepository->find($id);
    }

    public function createProduct(array $data)
    {
        if (request()->hasFile('image')) {
            $data['image'] = request()->file('image')->store('products', 'public');
        }
        return $this->productRepository->create($data);
    }
    public  function updateProduct(int $id, array $data)
    {
        $product = $this->productRepository->find($id);

        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {

            // old image save
            $oldImage = $product->image;

            // upload new
            $data['image'] = $data['image']->store('products', 'public');

            // update DB first
            $product = $this->productRepository->update($id, $data);

            if ($oldImage) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldImage);
            }

            return $product;
        }

        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id)
    {
        $product = $this->productRepository->find($id);
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }
        $this->productRepository->delete($id);
    }
}
