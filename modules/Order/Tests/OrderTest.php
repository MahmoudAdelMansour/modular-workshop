<?php

namespace Modules\Order\Tests;
use Modules\Order\Models\Order;
use Tests\TestCase;

class OrderTest extends TestCase
{
    public function test_it_creates_an_order()
    {
        $order = new Order();
        dump($order);
        $this->assertTrue(true);

    }
}
