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

    public function test_save_todo()
    {
        $this->todolistService->saveTodo('1', 'Eko');

        $todolist = Session::get('todolist');
        foreach ($todolist as $value) {
            self::assertEquals('1', $value['id']);
            self::assertEquals('Eko', $value['todo']);
        }
    }

    public function testGetTodoListEmpety()
    {
        self::assertEquals([], $this->todolistService->getTodo());
    }
    public function testGetTodoListNotEmpety()
    {
        $expected = [
            [
                "id" => "1",
                "todo" => "Eko"
            ],
            [
                "id" => "2",
                "todo" => "Kurniawan"
            ]
        ];

        $this->todolistService->saveTodo("1","Eko");
        $this->todolistService->saveTodo("2","Kurniawan");

        self::assertEquals($expected, $this->todolistService->getTodo());
        
    }

    public function testRemoveTodo()
    {
        $this->todolistService->saveTodo("1", "Eko");
        $this->todolistService->saveTodo("2", "Kurniawan");
        
        self::assertEquals(2, sizeof($this->todolistService->getTodo()));
        $this->todolistService->removeTodo("3");
        self::assertEquals(2, sizeof($this->todolistService->getTodo()));
        $this->todolistService->removeTodo("1");
        self::assertEquals(1, sizeof($this->todolistService->getTodo()));
        $this->todolistService->removeTodo("2");
        self::assertEquals(0, sizeof($this->todolistService->getTodo()));
    }

    
}
