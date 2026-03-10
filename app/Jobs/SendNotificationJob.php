<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Notifications;
use Pusher\Pusher;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $notification;

    public function __construct(Notifications $notification)
    {
        $this->notification = $notification;
    }

    public function handle()
    {
        $pusher = new Pusher(
            '8c8587118c097cac1a3d',
            'c4e1a0a76178b90f7433',
            '2124945',
            [
                'cluster' => 'mt1',
                'useTLS' => true
            ]
        );

        $channel = 'notifications.' . 4;

        $pusher->trigger($channel, 'new-notification', [
            'id' => $this->notification->id,
            'message' => $this->notification->message,
            'url' => $this->notification->url,
            'to_user' => $this->notification->to_user,
            'time' => date('Y-m-d H:i:s')
        ]);
    }
}
