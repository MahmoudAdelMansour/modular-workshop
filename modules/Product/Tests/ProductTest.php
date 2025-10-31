<?php

namespace Modules\Order\Tests;
use Modules\Product\Models\Product;
use Tests\TestCase;


class ProductTest extends TestCase
{
    public function test_it_creates_an_products()
    {
        $product = Product::factory()->create();
        dump($product);
        $this->assertTrue(true);

    }
}
