<?php

namespace App\Listeners;

use App\Events\SendMessageEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendMessageListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     *
     * @param  SendMessageEvent  $event
     * @return void
     */

    public function handle(SendMessageEvent $event): void
    {
        $data = [
            'sender_id' => $event->sender_id,
            'receiver_id' => $event->receiver_id,
            'message' => $event->message,
            'socket' => $event->socket,
        ];
        \Log::info('Event data: ' . json_encode($data));
    }
}
