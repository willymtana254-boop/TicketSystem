<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TicketComment;

class Ticket extends Model
{
    protected $guarded = [];
    protected $casts =['resolved_at' => 'datetime'];

    public function department() {
        return
        $this->belongsTo(Department::class);
    }
    
    public function requester() {
        return
        $this->belongsTo(User::class,'requester_id');
    }

    public function officer() {
        return
        $this->belongsTo(User::class,'officer_id');
    }

    public function comments() {
        return 
        $this->hasMany(TicketComment::class);
    }
}