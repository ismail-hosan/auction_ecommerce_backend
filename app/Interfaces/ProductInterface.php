<?php
namespace App\Interfaces;

interface ProductInterface
{
    /**
     * Fatch all Of products
     */
    public function getProducts();

    /**
     * Create new product
     */
    public function createProduct($request, $productProp);

    /**
     * Update product
     */
    public function updateProduct($id, $request);
}

