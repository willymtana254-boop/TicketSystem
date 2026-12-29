<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketSubmitted extends Notification
{
    public function __construct(public Ticket $ticket) {}
    
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New ticket #{$this->ticket->id}: {$this->ticket->title}")
            ->line("Department:{$this->ticket->department->name}")
            ->line("Priority: {$this->ticket->priority}")
            ->line('Officer:'. ($this->ticket->officer?->name ?? 'Unassigned'))
            ->action('View ticket', route('tickets.show',$this->ticket));
    }     
}