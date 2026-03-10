<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Notifications;
use App\Jobs\SendNotificationJob;

class SendPendingNotifications extends Command
{
    protected $signature = 'notifications:send';
    protected $description = 'Send pending notifications via Pusher';

    public function handle()
    {
        $notifications = Notifications::where('seen', 0)->get();

        foreach ($notifications as $notification) {
            SendNotificationJob::dispatch($notification);

            // Optionally mark as sent
            $notification->seen = 1;
            $notification->save();
        }

        $this->info('Notifications dispatched successfully.');
    }
}
