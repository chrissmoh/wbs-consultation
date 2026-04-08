<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\ConsultationSchedule;
use App\Services\ConsultationService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('consultations:send-reminders', function (ConsultationService $service) {
    $targetDate = now()->addDay()->toDateString();

    $schedules = ConsultationSchedule::query()
        ->with(['consultationRequest.notificationLogs', 'slot'])
        ->where('status', 'scheduled')
        ->whereHas('slot', fn ($q) => $q->whereDate('slot_date', $targetDate))
        ->get();

    $sent = 0;
    foreach ($schedules as $schedule) {
        $request = $schedule->consultationRequest;
        if (! $request || $request->status !== 'scheduled') {
            continue;
        }

        $alreadySent = $request->notificationLogs()
            ->where('type', 'reminder')
            ->where('status', 'sent')
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if ($alreadySent) {
            continue;
        }

        $service->sendLoggedNotification($request, 'reminder');
        $sent++;
    }

    $this->info("Reminder emails sent: {$sent}");
})->purpose('Send reminder emails for tomorrow scheduled consultations');

Schedule::command('consultations:send-reminders')->dailyAt('07:00');
