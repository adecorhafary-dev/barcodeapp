<?php

namespace Tests\Unit;

use App\Models\Product;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ProductImageUrlTest extends TestCase
{
    public function test_uploaded_product_photo_uses_public_storage_url(): void
    {
        URL::forceRootUrl('http://app-barcode.test');
        $product = new Product(['photo' => 'products/sample.jpg']);

        $this->assertSame(
            'http://app-barcode.test/storage/products/sample.jpg',
            $product->imageUrl()
        );
    }

    public function test_external_product_photo_is_preserved(): void
    {
        $url = 'https://example.com/product.jpg';
        $product = new Product(['photo' => $url]);

        $this->assertSame($url, $product->imageUrl());
    }
}
