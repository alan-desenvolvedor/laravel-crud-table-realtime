<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EventTable implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $dados;

    public function __construct($dados)
    {
        $this->dados = $dados; 
    }

    public function broadcastOn()
    {
        return new Channel('laravel-crud-table');
    }

    public function broadcastAs()
    {
        return 'tabela.atualizada'; 
    }
}
