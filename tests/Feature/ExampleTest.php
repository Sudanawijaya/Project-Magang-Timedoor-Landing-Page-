<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_renders_the_academy_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('landing')
            ->assertSeeText('Timedoor Academy Clone')
            ->assertSeeText('What Parents Are Saying');
    }
}
