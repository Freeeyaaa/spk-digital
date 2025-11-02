<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SuratPenugasanDikirim
{
    public $surat, $rolePenerima;
public function __construct($surat, $rolePenerima) {
    $this->surat = $surat;
    $this->rolePenerima = $rolePenerima;
}
public function broadcastOn() {
    return new Channel('role-' . $this->rolePenerima);
}
public function broadcastAs() {
    return 'surat-baru';
}
}
