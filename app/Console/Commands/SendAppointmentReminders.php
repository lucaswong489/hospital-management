<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendAppointmentReminders extends Command
{
    protected $signature = 'notifications:send-appointment-reminders';

    protected $description = 'Create an in-app reminder notification for each doctor with an appointment scheduled today';

    public function handle(): int
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', today())
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->get();

        $created = 0;

        foreach ($appointments as $appointment) {
            // Idempotent: skip if this exact appointment was already reminded today
            // (the [#id] marker in the message is the de-dupe key — no extra column needed).
            $alreadyReminded = Notification::where('user_id', $appointment->user_id)
                ->where('type', 'Appointment')
                ->whereDate('created_at', today())
                ->where('message', 'like', "%[#{$appointment->id}]%")
                ->exists();

            if ($alreadyReminded) {
                continue;
            }

            Notification::create([
                'user_id' => $appointment->user_id,
                'title'   => 'Appointment Reminder',
                'message' => "Appointment with {$appointment->patient->full_name} is scheduled today at "
                    . Carbon::parse($appointment->appointment_time)->format('h:i A') . ". [#{$appointment->id}]",
                'type'    => 'Appointment',
            ]);

            $created++;
        }

        $this->info("Sent {$created} appointment reminder(s) for " . count($appointments) . " appointment(s) today.");

        return self::SUCCESS;
    }
}
