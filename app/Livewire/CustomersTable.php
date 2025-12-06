<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Clientes;
use Illuminate\Support\Facades\Log;

class CustomersTable extends Component
{
    public $total = 0;

    // Listener para eventos Livewire (nome do evento enviado pelo JS)

    // protected $listeners = [
    //     'atualizar-total'  // este deve ser o mesmo nome usado no JS
    // ];

    protected $listeners = ['echo:laravel-crud-table,EventTable' => 'atualizarTotal'];


    public function mount()
    {
        $this->total = Clientes::count();
    }

    public function atualizarTotal($payload)
    {
        $this->total = $payload['total'] ?? 0;
    }

    public function render()
    {
        return view('clientes.livewire.customers-table');
    }
}
