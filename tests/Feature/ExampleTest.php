<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_home_page_loads_for_robots_and_curl(): void
    {
        foreach (['Googlebot/2.1 (+http://www.google.com/bot.html)', 'curl/8.5.0', ''] as $ua) {
            $this->withHeaders(['User-Agent' => $ua])->get('/')->assertOk();
        }
    }

    public function test_unknown_page_is_not_found(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
    }
}
