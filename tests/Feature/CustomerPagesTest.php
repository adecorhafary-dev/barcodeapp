<?php

namespace Tests\Feature;

use Tests\TestCase;

class CustomerPagesTest extends TestCase
{
    public function test_customer_pages_are_available(): void
    {
        $pages = [
            '/',
            '/menu?table=08',
            '/menu/kopi-susu-iteng?table=08',
        ];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get('/menu/tidak-ditemukan')->assertNotFound();
    }
}
