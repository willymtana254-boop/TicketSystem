<?php
namespace App\Console\Commands;

use App\Models\{Ticket,User};
use App\Notifications\TicketUpdate;
use Illuminate\Console\Command;

class EscalateTickets extends Command
{
    protected $signature = 'helpdesk:escalate';
    protected $description= 'Email admin about overdue tickets';

    public function handle(): void
    {
        $late = Ticket::where('status','!=','resolved')
     ->whereNull('escalated_at')->where('due_at','<',now())->get();

        foreach($late as $ticket)
        {
                foreach     
        (User::where('role','admin')->get() as $admin) {
            rescue(fn () => $admin->notify(new TicketUpdate($ticket, 'This ticket is overdue')));
        }
        $ticket->update(['eescalated_at' =>now()]); 
        }

        $this->info("Escalated:{$late->count()}");
    }
}