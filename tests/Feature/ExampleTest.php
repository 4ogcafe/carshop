<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_japanese_homepage_and_loads_successfully(): void
    {
        $this->get('/')->assertRedirect('/ja');
        $this->get('/ja')->assertOk();
    }
}
