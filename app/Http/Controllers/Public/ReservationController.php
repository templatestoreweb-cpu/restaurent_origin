<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Services\ReservationService;
use App\Notifications\ReservationConfirmed;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private readonly ReservationService $reservationService) {}

    public function index(): View
    {
        $branches = Branch::active()->orderBy('sort_order')->get();
        return view('public.reservation.index', compact('branches'));
    }

    public function getSlots(Request $request)
    {
        $request->validate(['date' => 'required|date|after_or_equal:today', 'branch_id' => 'nullable|integer']);
        $slots = $this->reservationService->getAvailableSlots($request->date, $request->branch_id);
        return response()->json(['slots' => $slots]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:200',
            'phone'        => 'required|string|max:20',
            'date'         => 'required|date|after_or_equal:today',
            'time'         => 'required|string',
            'party_size'   => 'required|integer|min:1|max:20',
            'occasion'     => 'nullable|string|max:50',
            'special_requests' => 'nullable|string|max:500',
            'seating'      => 'nullable|string|in:indoor,outdoor,bar',
            'high_chair'   => 'nullable|boolean',
            'wheelchair'   => 'nullable|boolean',
            'branch_id'    => 'nullable|integer|exists:branches,id',
        ]);

        if (!$this->reservationService->isSlotAvailable($request->date, $request->time, $request->party_size, $request->branch_id)) {
            return back()->withErrors(['time' => 'Sorry, this time slot is no longer available. Please choose another time.'])->withInput();
        }

        $reservation = $this->reservationService->create($request->all());

        // Send confirmation notification
        $reservation->guest_email && \Illuminate\Support\Facades\Notification::route('mail', $reservation->guest_email)
            ->notify(new ReservationConfirmed($reservation));

        return redirect()->route('reservation.confirmation', $reservation->reservation_number)
            ->with('success', 'Your reservation has been submitted successfully!');
    }

    public function confirmation(string $number): View
    {
        $reservation = \App\Models\Reservation::where('reservation_number', $number)->firstOrFail();
        return view('public.reservation.confirmation', compact('reservation'));
    }
}
