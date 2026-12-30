<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketUpdate extends Notification
{
    public function __construct(public Ticket $ticket,public string $message){}

    public function via (object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->subject( "Ticket #{$this->ticket->id}:{$this->message}")
        ->line($this->message)
        ->line("Title:{$this->ticket->title}")
        ->action('View ticket',route('tickets.show',$this->ticket));
    }
}