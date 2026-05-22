<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Branch;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReservationService
{
    // No payment dependency — reservations use on-site or deposit flow only

    /**
     * Check if a time slot is available.
     */
    public function isSlotAvailable(string $date, string $time, int $partySize, ?int $branchId = null): bool
    {
        $maxCapacity = (int) Setting::get('max_table_capacity', 100);

        $existingPartySize = Reservation::where('reservation_date', $date)
            ->where('reservation_time', $time)
            ->where('branch_id', $branchId)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->sum('party_size');

        return ($existingPartySize + $partySize) <= $maxCapacity;
    }

    /**
     * Get available time slots for a date.
     */
    public function getAvailableSlots(string $date, ?int $branchId = null): array
    {
        $branch = $branchId ? Branch::find($branchId) : Branch::where('is_main', true)->first();
        if (! $branch) return [];

        $dayOfWeek = strtolower(date('l', strtotime($date)));
        $hours = $branch->openingHours->firstWhere('day', $dayOfWeek);

        if (! $hours || $hours->is_closed) return [];

        $slots = [];
        $start = strtotime($hours->open_time);
        $end   = strtotime($hours->close_time);
        $interval = 30 * 60; // 30 min slots

        // No bookings in last 1 hour before close
        $lastBooking = $end - (60 * 60);

        for ($time = $start; $time <= $lastBooking; $time += $interval) {
            $timeStr = date('H:i', $time);

            // Skip break times
            if ($hours->break_start && $hours->break_end) {
                $breakStart = strtotime($hours->break_start);
                $breakEnd   = strtotime($hours->break_end);
                if ($time >= $breakStart && $time < $breakEnd) continue;
            }

            // Skip past times for today
            if ($date === now()->toDateString() && $time <= strtotime(now()->format('H:i'))) continue;

            $slots[] = [
                'time'      => $timeStr,
                'label'     => date('g:i A', $time),
                'available' => true, // Detailed check done separately
            ];
        }

        return $slots;
    }

    /**
     * Create a new reservation.
     */
    public function create(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $depositRequired = (bool) Setting::get('reservation_deposit_required', false);
            $depositAmount   = (float) Setting::get('reservation_deposit_amount', 25);

            return Reservation::create([
                'user_id'              => Auth::id(),
                'branch_id'            => $data['branch_id'] ?? null,
                'guest_name'           => $data['name'],
                'guest_email'          => $data['email'],
                'guest_phone'          => $data['phone'],
                'reservation_date'     => $data['date'],
                'reservation_time'     => $data['time'],
                'party_size'           => $data['party_size'],
                'occasion'             => $data['occasion'] ?? null,
                'special_requests'     => $data['special_requests'] ?? null,
                'high_chair_needed'    => $data['high_chair'] ?? false,
                'wheelchair_accessible'=> $data['wheelchair'] ?? false,
                'seating_preference'   => $data['seating'] ?? null,
                'deposit_required'     => $depositRequired,
                'deposit_amount'       => $depositRequired ? $depositAmount : 0,
                'deposit_status'       => $depositRequired ? 'pending' : 'not_required',
                'status'               => $depositRequired ? 'pending' : 'confirmed',
                'confirmed_at'         => $depositRequired ? null : now(),
            ]);
        });
    }

    /**
     * Confirm a reservation.
     */
    public function confirm(Reservation $reservation): Reservation
    {
        $reservation->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
        ]);

        return $reservation->fresh();
    }

    /**
     * Cancel a reservation.
     */
    public function cancel(Reservation $reservation, string $reason = ''): bool
    {
        if (in_array($reservation->status, ['completed', 'cancelled'])) {
            return false;
        }

        $reservation->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at'        => now(),
        ]);

        return true;
    }

    /**
     * Get reservation stats.
     */
    public function getStats(): array
    {
        return [
            'today'    => Reservation::whereDate('reservation_date', today())->whereNotIn('status', ['cancelled','no_show'])->count(),
            'upcoming' => Reservation::upcoming()->count(),
            'pending'  => Reservation::where('status','pending')->count(),
            'this_month' => Reservation::whereMonth('reservation_date', now()->month)->count(),
        ];
    }
}
