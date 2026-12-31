<?php

namespace App\Http\Controllers;

use App\Models\{Department, Ticket};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExtraController extends Controller
{
    public function attachment(Ticket $ticket)
    {
        app(HelpdeskController::class)->authorizeTicket($ticket);
        abort_unless($ticket->attachment, 404);

        return Storage::disk('local')->response($ticket->attachment);
    }

    public function rate(Request $r, Ticket $ticket)
    {
        abort_unless($ticket->requester_id === $r->user()->id && $ticket->status === 'resolved', 403);
        $ticket->update($r->validate(['rating' => 'required|integer|between:1,5']));

        return back()->with('ok', 'Thank you for your rating.');
    }

    public function solutions(Request $r)
    {
        $s = $r->query('search');
        $solutions = DB::table('solutions')
            ->when($s, fn ($q) => $q->where('title', 'like', "%{$s}%")
                ->orWhere('steps', 'like', "%{$s}%"))
            ->orderBy('title')
            ->get();

        return view('solutions', compact('solutions'));
    }

    public function storeSolution(Request $r)
    {
        abort_if($r->user()->role === 'staff', 403);
        $data = $r->validate(['title' => 'required|max:150', 'steps' => 'required']);

        DB::table('solutions')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('ok', 'Solution saved.');
    }

    public function report()
    {
        abort_unless(auth()->User()->role === 'admin', 403);
        $tickets = Ticket::all()->groupBy('department_id');

        $rows = Department::orderBy('name')->get()->map(function ($d) use ($tickets) {
            $all = $tickets->get($d->id, collect());
            $done = $all->whereNotNull('resolved_at');

            return [
                'name' => $d->name,
                'total' => $all->count(),
                'resolved' => $done->count(),
                'hours' => round($done->avg(fn ($t) => $t->created_at->diffInMinutes($t->resolved_at) / 60) ?? 0, 1),
                'rating' => round($all->avg('rating') ?? 0, 1),
            ];
        });

        $assets = Ticket::whereNotNull('asset_tag')->selectRaw('asset_tag, count(*) as n')
        ->groupBy('asset_tag')->orderByDesc('n')->limit(10)->get();

        return view('report',compact('rows','assets'));

    
    }
}