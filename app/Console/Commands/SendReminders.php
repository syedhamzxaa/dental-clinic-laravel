<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reminder;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send pending appointment reminders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();
        
        // Fetch all reminders that are pending and due
        $dueReminders = Reminder::where('Delivery_Status', 'Pending')
            ->where('Schedule_Time', '<=', $now)
            ->get();

        if ($dueReminders->isEmpty()) {
            $this->info('No pending reminders to send.');
            return;
        }

        foreach ($dueReminders as $reminder) {
            // Add your logic to send SMS or Email here
            $this->info("Sending reminder for Appointment ID: " . $reminder->Appointment_ID);

            // Update status
            $reminder->update([
                'Delivery_Status' => 'Sent',
                'Sent_Time' => now()
            ]);
        }

        $this->info('Successfully processed ' . $dueReminders->count() . ' reminders.');
    }
}