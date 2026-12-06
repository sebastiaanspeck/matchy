<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_unknown_page_is_not_found(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
    }
}
