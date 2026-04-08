<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSlotRequest;
use App\Models\AdminActionLog;
use App\Models\ConsultationSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SlotController extends Controller
{
    public function index(): View
    {
        $slots = ConsultationSlot::with('creator')
            ->orderByDesc('slot_date')
            ->orderBy('start_time')
            ->paginate(20);

        return view('admin.slots.index', compact('slots'));
    }

    public function create(): View
    {
        return view('admin.slots.create');
    }

    public function store(StoreSlotRequest $request): RedirectResponse
    {
        ConsultationSlot::create([
            ...$request->validated(),
            'is_available' => $request->boolean('is_available', true),
            'created_by'   => Auth::id(),
        ]);

        return redirect()
            ->route('admin.slots.index')
            ->with('success', 'Time slot created successfully.');
    }

    public function edit(ConsultationSlot $slot): View
    {
        return view('admin.slots.edit', compact('slot'));
    }

    public function update(StoreSlotRequest $request, ConsultationSlot $slot): RedirectResponse
    {
        $slot->update([
            ...$request->validated(),
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('admin.slots.index')
            ->with('success', 'Time slot updated successfully.');
    }

    public function destroy(ConsultationSlot $slot): RedirectResponse
    {
        if ($slot->booked_count > 0) {
            return back()->withErrors(['error' => 'Cannot delete a slot that has bookings.']);
        }

        $id = $slot->id;
        $slot->delete();
        AdminActionLog::record('slot_deleted', ConsultationSlot::class, $id, 'Slot deleted');

        return redirect()
            ->route('admin.slots.index')
            ->with('success', 'Time slot deleted.');
    }

    public function toggle(ConsultationSlot $slot): RedirectResponse
    {
        $slot->update(['is_available' => ! $slot->is_available]);
        AdminActionLog::record(
            'slot_availability_toggled',
            ConsultationSlot::class,
            $slot->id,
            $slot->is_available ? 'Set available' : 'Set unavailable'
        );

        return back()->with('success', 'Slot availability updated.');
    }
}
