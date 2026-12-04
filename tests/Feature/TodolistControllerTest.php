<?php

namespace Tests\Feature;

use Tests\TestCase;

class TodolistControllerTest extends TestCase
{
    public function test_todolist()
    {
        $this->withSession([
            'user' => 'kurir',
            'todolist' => [
                [
                    'id' => '1',
                    'todo' => 'Eko',
                ],
                [
                    'id' => '2',
                    'todo' => 'Kurniawan',
                ],

            ],
        ])->get('/todolist')
            ->assertSeeText('1')
            ->assertSeeText('Eko')
            ->assertSeeText('2')
            ->assertSeeText('Kurniawan');
    }

    public function test_add_todo_filed()
    {
        $this->withSession([
            'user' => 'kurir',
        ])->post('/todolist', [])
            ->assertSeeText('Todo is required');
    }

    public function test_add_todo_succes()
    {
        $this->withSession([
            'user' => 'kurir',
        ])->post('/todolist', [
            'todo' => 'Eko',
        ])->assertRedirect('/todolist');
    }

    public function test_remove_todolist()
    {
        $this->withSession([
            'user' => 'kurir',
            'todolist' => [
                [
                    'id' => '1',
                    'todo' => 'Eko',
                ],
                [
                    'id' => '2',
                    'todo' => 'Kurniawan',
                ],

            ],
        ])->post('/todolist/1/delete')
            ->assertRedirect('/todolist');
    }
}
