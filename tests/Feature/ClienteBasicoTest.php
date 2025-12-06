<?php

namespace Tests\Feature;

use Tests\TestCase;

class ClienteBasicoTest extends TestCase
{
    /** @test */
    public function pagina_clientes_responde_ok()
    {
        $response = $this->get('/admin/clientes');

        $response->assertStatus(302);
    }
}
