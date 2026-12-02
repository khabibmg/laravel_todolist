<?php

namespace Tests\Feature;

use App\Services\TodolistService;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class TodolistServiceTest extends TestCase
{
    private TodolistService $todolistService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->todolistService = $this->app->make(TodolistService::class);
    }

    public function test_todolist_not_null()
    {
        self::assertNotNull($this->todolistService);
    }

    public function testSaveTodo()
    {
        $this->todolistService->saveTodo("1", "Eko");

        $todolist = Session::get("todolist");
        foreach ($todolist as $value)
            {
                self::assertEquals("1", $value['id']);
                self::assertEquals("Eko", $value['todo']);
            }
    }
}
