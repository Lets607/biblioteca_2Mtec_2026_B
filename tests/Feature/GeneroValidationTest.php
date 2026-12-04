<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GeneroValidationTest extends TestCase
{
   use RefreshDatabase;

    public function test_genero_nome_is_required()
    {
        $response = $this->post('/generos', [
            'GNRNOME' => '',
        ]);

        $response->assertSessionHasErrors('GNRNOME');
    }

    public function test_genero_nome_min_chars()
    {
        $response = $this->post('/generos', [
            'GNRNOME' => 'Ab',
        ]);

        $response->assertSessionHasErrors('GNRNOME');
    }
}
