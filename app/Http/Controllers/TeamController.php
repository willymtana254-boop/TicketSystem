<?php

namespace App\Http\Controllers;

use App\Models\{Department,Ticket,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    private function onlyTeam(): void
    {
        abort_if(auth()->user()->role === 'staff', 403);
    }

    public function index()
    {
        $this->onlyTeam();

        return view('team',[
            'officer' => User::where('role','officers')->orderBy('name')->get(),
            'departments'=>Department::orderBy('name')->get(),
            'notes' => DB::table('handover_notes as n')
            ->join('departments as d','d.id','=','n.department_id')
            ->join('users as u','u.id','=','n.user_id')
            ->select('n.body','n.created_at', 'd.name as author')
            ->orderByDesc('n.id')->limit(30)->get(),
        ]);
    }

    public function leave(Request $r)
    {
        $this->onlyTeam();
        $data = $r->validate([
            'user_id' => 'required|exists:users,id',
            'on_leave_until' => 'nullable|date',
            'phone' => ['nullable','regex:/^\+254\d{9}$/'],
        ]);
        $user =
        User::findOrFail($data['user_id']);

        abort_unless($r->user()->role === 'admin' || $r->user()->id === $user->id,403);

        $user->on_leave_until = $data['on_leave_until'] ?? null;
        if (!
        empty($data['phone'])) {
        $user->phone = $data['phone'];
        }
        $user->save();

        Artisan::call('helpdesk:rotate');// hand over their tickets now

        return back()->with('ok','Availability saved.');
        }

        public function note (Request $r)
        {
            $this->onlyTeam();
            $data = $r->validate([
                'department_id'=>'required|exits:departments,id',
                'body'=> 'required'
            ]);
            DB::table('handover_notes')->insert($data + [
                'user_id'=>$r->user()->id,'created_at'=> now(),
                'updated'=> now(),
            ]);

            return back()->with('ok','Note saved.');
        }

        public function respond(Request $r,Ticket $ticket)
        {
            abort_unless($ticket ->requester_id === $r->user()->id && $ticket->status === 'resolved', 403);

            if ($r->input('answer') === 'reopen') {
                $hours = ['high' =>4,'medium'=> 24,'low'=> 72]
                [$ticket->priority] ?? 24;
                $ticket->forcefill([
                    'status'=> 'open',
                    'resolved_at' => null,
                    'confirmed_at' => null,
                    'escalated_at' => null,
                    'due_at' => now()->addHours($hours),
                ])->save();
                
                return back()->with('ok', 'Ticket reopened.');
            
        }

            $ticket->forceFill(['confirmed_at'=> now()])->save();

            return back()->with('ok','Thank you for confirming.');


    
    }
}