<?php

namespace App\Http\Controllers;

use App\Models\{Department, Rotation, Ticket};
use App\Services\Helpdesk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpdeskController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email or password is incorrect.']);
        }

        $r->session()->regenerate();

        return redirect()->route('tickets.index');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function index(Request $r)
    {
        $u = $r->user();
        $q = Ticket::with('department', 'officer')->latest();

        if ($u->role === 'officer') {
            $q->where(fn ($w) => $w->where('officer_id', $u->id)
                ->orWhere('department_id', $u->currentDepartmentId()));
        } elseif ($u->role !== 'admin') {
            $q->where('requester_id', $u->id);
        }

        $filtered = $q->clone()
            ->when($r->query('search'), fn ($w, $s) => $w->where('title', 'like', "%{$s}%"))
            ->when($r->query('status'), fn ($w, $s) => $w->where('status', $s));

        return view('tickets.index', [
            'tickets' => $filtered->paginate(20)->withQueryString(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $r, Helpdesk $desk)
    {
        $data = $r->validate([
            'title' => 'required|max:150',
            'description' => 'required',
            'priority' => 'required|in:low,medium,high',
            'department_id' => 'required|exists:departments,id',
            'category' => 'required|in:Network,Printer,Software,Hardware,Email,Other',
            'attachment' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('attachment')) {
            $data['attachment'] = $r->file('attachment')->store('attachments', 'local');
        }

        Ticket::create($data + [
            'requester_id' => $r->user()->id,
            'officer_id' => $desk->pickOfficer((int) $data['department_id']),
        ]);

        return back()->with('ok', 'Ticket submitted.');
    }

    public function authorizeTicket(Ticket $t): void
    {
        $u = auth()->user();

        abort_unless($u->role === 'admin' || $t->requester_id === $u->id
            || ($u->role === 'officer' && ($t->officer_id === $u->id
            || $t->department_id === $u->currentDepartmentId())), 403);
    }

    public function show(Ticket $ticket)
    {
        $this->authorizeTicket($ticket);

        return view('tickets.show', compact('ticket'));
    }

    public function update(Request $r, Ticket $ticket)
    {
        $this->authorizeTicket($ticket);

        $data = $r->validate([
            'comment' => 'nullable|string',
            'status' => 'nullable|in:open,in_progress,resolved',
        ]);

        if (! empty($data['comment'])) {
            $ticket->comments()->create(['user_id' => $r->user()->id, 'body' => $data['comment']]);
        }

        if (! empty($data['status']) && $r->user()->role !== 'staff' && $data['status'] !== $ticket->status) {
            $ticket->update([
                'status' => $data['status'],
                'resolved_at' => $data['status'] === 'resolved' ? now() : null,
            ]);
        }

        return back()->with('ok', 'Ticket updated.');
    }

    public function rotations()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $rotations = Rotation::with('user', 'department')
            ->whereDate('ends_on', '>=', today())
            ->orderBy('starts_on')
            ->orderBy('department_id')
            ->get();

        return view('rotations.index', ['rotations' => $rotations]);
    }

    public function generate(Request $r, Helpdesk $desk)
    {
        abort_unless($r->user()->role === 'admin', 403);
        $data = $r->validate(['starts_on' => 'required|date', 'weeks' => 'required|integer|min:1|max:26']);

        $desk->generateRotation(Carbon::parse($data['starts_on']), (int) $data['weeks']);

        return back()->with('ok', 'Rotation created.');
    }
}