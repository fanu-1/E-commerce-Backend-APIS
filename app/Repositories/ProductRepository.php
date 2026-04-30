<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository implements Interfaces\ProductRepositoryInterface
{
    public function all()
    {
        return Product::with('category')->get();
    }

    public function find(int $id)
    {
        return Product::with('category')->find($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(int $id, array $data)
    {
        $product = $this->find($id);
        $product->update($data);
        return $product;
    }

    public function delete(int $id)
    {
        $product = $this->find($id);
        $product->delete();
    }
}


