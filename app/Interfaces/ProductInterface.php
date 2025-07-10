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
    public function createProduct($request);

    public function updateProduct($id, $request);
}

