<?php

namespace Database\Seeders;

use App\Models\ConsultationSlot;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConsultationSlotSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $slots = [
            ['start_time' => '09:00', 'end_time' => '10:00', 'days_ahead' => 1],
            ['start_time' => '10:30', 'end_time' => '11:30', 'days_ahead' => 1],
            ['start_time' => '14:00', 'end_time' => '15:00', 'days_ahead' => 2],
            ['start_time' => '15:30', 'end_time' => '16:30', 'days_ahead' => 2],
            ['start_time' => '09:00', 'end_time' => '10:00', 'days_ahead' => 5],
            ['start_time' => '11:00', 'end_time' => '12:00', 'days_ahead' => 5],
            ['start_time' => '14:00', 'end_time' => '15:30', 'days_ahead' => 7],
        ];

        foreach ($slots as $slot) {
            ConsultationSlot::create([
                'slot_date'    => now()->addDays($slot['days_ahead'])->toDateString(),
                'start_time'   => $slot['start_time'],
                'end_time'     => $slot['end_time'],
                'location'     => 'WBS Consultation Room, Level 3',
                'capacity'     => 2,
                'booked_count' => 0,
                'is_available' => true,
                'created_by'   => $admin->id,
            ]);
        }
    }
}
