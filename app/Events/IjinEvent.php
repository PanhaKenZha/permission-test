<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Notification;

class IjinEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $name;
    public $description;
    public $read_at;
    public $divisi_ids;
    public $created_todays;

    public function __construct($name, $description,$read_at,$divisi_ids,$created_todays)
    {
        $this->name = $name;
        $this->description = $description;
        $this->read_at = $read_at;
        $this->divisi_ids = $divisi_ids;
        $this->created_todays = $created_todays;

        $notif              = new Notification;
        $notif->name        = $this->name;
        $notif->description = $this->description;
        $notif->read_at = $this->read_at;
        $notif->divisi_id = $this->divisi_ids;
        $notif->created_today = $this->created_todays;
        $notif->save();
    }

    public function broadcastOn()
    {
       
        return new Channel('notif-channel',);
    }

    public function broadcastAs()
    {
        return 'notif-event';
    }
}
