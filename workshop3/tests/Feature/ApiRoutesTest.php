<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_and_course_api_routes_are_available(): void
    {
        $this->getJson('/api/students')->assertOk();
        $this->getJson('/api/courses')->assertOk();
    }
}
