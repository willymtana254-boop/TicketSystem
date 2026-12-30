<?php
namespace App\Models;

use App\Notifications\TicketUpdate;
use Illuminate\Database\Eloquent\Model;
use App\Notifications\TicketSubmitted;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

class Ticket extends Model
{
    protected $guarded = [];
    protected $casts = [ 'resolved_at'=>'datetime'];

    protected static function booted(): void
    {
        static::creating(function(Ticket $ticket) {
            $hours = ['high'=> 4,'medium' => 24, 'low' => 72][$ticket->priority] ?? 24;
            $ticket->due_at = now()->addHours($hours);
        });
    
        //rescue() stops a mail failure from breaking the page
        static::created(function(Ticket $ticket) {
            $people = User::where('role','admin')
                ->orwhere('id',$ticket->officer_id)
                ->get();
            rescue(fn () => Notification::send($people, new TicketSubmitted($ticket)));
        });

        static::updated(function(Ticket $ticket) {
            if ($ticket->wasChanged('status'))
                {
                 $ticket->log("Status changed to {$ticket->status}");
                }
            
            if ($ticket->wasChanged('officer_id'))
                {
                    $ticket->log('Assigned to'.(User::find($ticket->officer_id)?-> name ?? 'nobody'));
                }
            if ($ticket->wasChanged('officer_id'))
                {
                    rescue(fn () => User::find($ticket->officer_id) ?->notify(new TicketUpdate($ticket, 'This ticket has been assigned to you')));
                }
            if ($ticket->wasChanged('status') && $ticket->status === 'resolved')
                {
                    rescue(fn () => $ticket->requester
                    ->notify(new TicketUpdate($ticket,'Your ticket has been resolved')));
            
                }
        });
    }

    public function log(string $entry): void
    {
        DB::table('ticket_logs')->insert([ 
            'ticket_id' => $this->id,
            'entry' => $entry .'by'. (auth()->user()?->name ?? 'System'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function isOverdue():bool
    {
        return $this->status !== 'resolved' && $this->due_at?->isPast();
    }

    public function department() { return $this->belongsTo(Department::class); }
    public function requester()  { return $this->belongsTo(User::class, 'requester_id'); }
    public function officer()    { return $this->belongsTo(User::class, 'officer_id'); }
    public function comments()   { return $this->hasMany(TicketComment::class); }
}