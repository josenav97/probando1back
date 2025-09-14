<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\Message;

class SendMessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    public $sender_id;
    public $receiver_id;
    public $message;
    public $path;

    public function __construct($sender_id, $receiver_id, $message , $path)
    {
        $this->sender_id = $sender_id;
        $this->receiver_id = $receiver_id;
        $this->message = $message;
        $this->path = $path;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */

    public function broadcastOn()
    {
        // return ['chat-root'];
        return new PrivateChannel('chat-root.'.$this->receiver_id);
        // return new Channel('chat-root');
    }

    public function broadcastWith()
    {
        return [
            'status'=> 'success',
            'message' => $this->message,
            'file_path' => $this->path,
        ];
    }
}
