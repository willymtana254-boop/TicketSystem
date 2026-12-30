<?php

namespace  App\Console\Commands;

use App\Models\{Rotation, Ticket};
use App\Services\Helpdesk;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RotateOfficers extends Command 
{
    protected $signature ='helpdesk:rotate';
    protected $description = 'Create the next rotaton and hand over unfinished tickets';

    public function handle(Helpdesk $desk): void
    {
        // 1.create the next rotation when fewer than 7 days remain

        $last = Rotation::max('ends_on');
        $next = $last ? Carbon::parse($last)->startOfDay()->addDay() : today();

        if ($next->lte(today()->addDays(7))) {
            $desk->generateRotation($next->max(today()),4);
            $this->info('New rotation created.');
        }

        // 2.Move ticket whose officer is no longer posted to that department
        $moved = 0;
        foreach (Ticket::where('status','!=','resolved')->get() as $ticket) {
            $onDuty = Rotation::where('department_id',$ticket->department_id)

            ->whereDate('starts_on', '<=',today())
            ->whereDate('ends_on','>=',today())
            ->pluck('user_id');

            if ($onDuty->isEmpty() ||
            $onDuty->contains($ticket->officer_id)){
                continue;
            }
            $ticket->update(['officer_id' =>$desk->pickOfficer($ticket->department_id)]);
            $moved++;
        }

        $this->info("Tickets handed over: {$moved}");
    }

}