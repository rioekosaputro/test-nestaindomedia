<?php

namespace Tests\Feature;

use Tests\TestCase;

class CustomerPageTest extends TestCase
{
    public function test_root_redirects_to_customer_list(): void
    {
        $this->get('/')->assertRedirect('/customers');
    }

    public function test_admin_pages_render(): void
    {
        $this->get('/customers')->assertOk()->assertSee('Daftar Customer');
        $this->get('/customers/create')->assertOk()->assertSee('Tambah Customer');
        $this->get('/customers/1/edit')->assertOk()->assertSee('Edit Customer');
    }
}
