<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationConfirmed extends Notification
{
    use Queueable;

    public function __construct(public readonly Reservation $reservation)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reservation Confirmed – ' . config('app.name'))
            ->greeting('Hello ' . ($this->reservation->guest_name ?? 'Guest') . '!')
            ->line('Your reservation has been confirmed. Here are the details:')
            ->line('**Date:** ' . $this->reservation->reservation_date->format('l, F j, Y'))
            ->line('**Time:** ' . date('g:i A', strtotime($this->reservation->reservation_time)))
            ->line('**Party size:** ' . $this->reservation->party_size)
            ->line('**Confirmation number:** ' . $this->reservation->reservation_number)
            ->action('View Confirmation', route('reservation.confirmation', ['number' => $this->reservation->reservation_number]))
            ->line('We look forward to seeing you. If you need to make changes, please contact us.')
            ->salutation('See you soon, ' . config('app.name'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'reservation_id'      => $this->reservation->id,
            'confirmation_number' => $this->reservation->reservation_number,
        ];
    }
}
