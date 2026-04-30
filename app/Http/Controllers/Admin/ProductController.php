<?php

namespace App\Http\Controllers\Admin;

use App\Classes\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCreateRequest;
use App\Http\Requests\ProductUpdateRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productSevice;

    public function __construct(\App\Services\ProductService $productSevice)
    {
        $this->productSevice = $productSevice;
    }

    public function index()
    {
        $product = $this->productSevice->getAllProducts();
        return ApiResponse::success($product);
    }

    public function show($id)
    {
        $product = $this->productSevice->getProductById($id);
        if (!$product) {
            return ApiResponse::error('Product not found', 404);
        }
        return ApiResponse::success($product);
    }

    public function store(ProductCreateRequest $request)
    {
        $data = $request->validated();
        $product = $this->productSevice->createProduct($data);
        return ApiResponse::success($product, 'Product created successfully', 201);
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        $data = $request->validated();
        $product = $this->productSevice->updateProduct($id, $data);
        if (!$product) {
            return ApiResponse::error('Product not found', 404);
        }
        return ApiResponse::success($product, 'Product updated successfully');
    }

    public function destroy($id)
    {
        $this->productSevice->deleteProduct($id);
        return ApiResponse::success(null, 'Product deleted successfully');
    }
}
