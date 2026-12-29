<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\TicketSubmitted;
use Illuminate\Support\Facades\Notification;

class Ticket extends Model
{
    protected $guarded = [];
    protected $casts = ['resolved_at' => 'datetime'];

    protected static function booted(): void
    {
        static::created(function (Ticket $ticket) {
            $people = User::where('role', 'admin')
                ->orwhere('id', $ticket->officer_id)
                ->get();
            // A mail failure must not stop the ticket being saved
            rescue(fn () => Notification::send($people, new TicketSubmitted($ticket)));
        });
    }

    public function department() { return $this->belongsTo(Department::class); }
    public function requester()  { return $this->belongsTo(User::class, 'requester_id'); }
    public function officer()    { return $this->belongsTo(User::class, 'officer_id'); }
    public function comments()   { return $this->hasMany(TicketComment::class); }
}