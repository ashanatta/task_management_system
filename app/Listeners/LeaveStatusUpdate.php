<?php

namespace App\Listeners;

use App\Events\LeaveEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LeaveStatusUpdate
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(LeaveEvent $event): void
    {
         $event->leave->update([
            'status' => $event->status,
        ]);
    }
}
