<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_redirects_to_employee_listing(): void
    {
        $this->get('/')
            ->assertRedirect(route('employees.index'));
    }
}